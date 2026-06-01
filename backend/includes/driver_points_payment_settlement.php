<?php
/**
 * Idempotent Visa settlement for driver negative points payments.
 * Balance + driver_points_movements are updated ONLY when $gateway_success is true
 * and the payment row is still pending.
 */

if (!function_exists('driver_points_payment_settle')) {

    /**
     * @param PDO $conn_pdo
     * @param int $payment_id
     * @param string|null $tran_ref
     * @param bool $gateway_success PayTabs respStatus === 'A' (authorized/success)
     * @param string|null $payment_response_json raw gateway payload for storage
     * @return array{ ok: bool, applied: bool, already_completed: bool, message?: string }
     */
    function driver_points_payment_settle(PDO $conn_pdo, int $payment_id, ?string $tran_ref, bool $gateway_success, ?string $payment_response_json): array
    {
        $payment_id = (int)$payment_id;
        if ($payment_id <= 0) {
            return ['ok' => false, 'applied' => false, 'already_completed' => false, 'message' => 'invalid_payment_id'];
        }

        $responseBlob = $payment_response_json !== null && $payment_response_json !== ''
            ? $payment_response_json
            : json_encode([], JSON_UNESCAPED_UNICODE);

        try {
            $conn_pdo->beginTransaction();

            $payment_stmt = $conn_pdo->prepare("
                SELECT id, driver_id, paid_points, cash_value, status, tran_ref
                FROM driver_points_payment_history
                WHERE id = :payment_id
                FOR UPDATE
            ");
            $payment_stmt->execute([':payment_id' => $payment_id]);
            $payment = $payment_stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                $conn_pdo->rollBack();
                return ['ok' => false, 'applied' => false, 'already_completed' => false, 'message' => 'payment_not_found'];
            }

            $driver_id = (int)($payment['driver_id'] ?? 0);
            $current_status = trim((string)($payment['status'] ?? ''));

            if ($current_status === 'completed') {
                $conn_pdo->commit();
                return ['ok' => true, 'applied' => false, 'already_completed' => true];
            }

            if ($current_status !== 'pending') {
                $conn_pdo->commit();
                return ['ok' => true, 'applied' => false, 'already_completed' => false, 'message' => 'payment_not_pending'];
            }

            if (!$gateway_success) {
                $fail_stmt = $conn_pdo->prepare("
                    UPDATE driver_points_payment_history
                    SET status = 'failed',
                        tran_ref = COALESCE(:tran_ref, tran_ref),
                        payment_response = :payment_response,
                        updated_at = NOW()
                    WHERE id = :payment_id AND status = 'pending'
                ");
                $fail_stmt->execute([
                    ':tran_ref' => $tran_ref ?: null,
                    ':payment_response' => $responseBlob,
                    ':payment_id' => $payment_id,
                ]);
                $conn_pdo->commit();
                return ['ok' => true, 'applied' => false, 'already_completed' => false];
            }

            $check_movements_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_movements'");
            if (!$check_movements_table || $check_movements_table->rowCount() === 0) {
                $conn_pdo->rollBack();
                return ['ok' => false, 'applied' => false, 'already_completed' => false, 'message' => 'movements_table_missing'];
            }

            $driver_stmt = $conn_pdo->prepare("SELECT points_balance, user_type_id FROM users WHERE id = :driver_id FOR UPDATE");
            $driver_stmt->execute([':driver_id' => $driver_id]);
            $driver = $driver_stmt->fetch(PDO::FETCH_ASSOC);

            if (!$driver || (int)($driver['user_type_id'] ?? 0) !== 5) {
                $conn_pdo->rollBack();
                return ['ok' => false, 'applied' => false, 'already_completed' => false, 'message' => 'invalid_driver'];
            }

            $balance_before = (int)($driver['points_balance'] ?? 0);
            $payable_points = $balance_before < 0 ? abs($balance_before) : 0;
            $applied_points = min((int)$payment['paid_points'], $payable_points);
            $balance_after = $balance_before + $applied_points;

            if ($applied_points > 0) {
                $update_user = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :driver_id");
                $update_user->execute([
                    ':points_balance' => $balance_after,
                    ':driver_id' => $driver_id,
                ]);

                $movement_stmt = $conn_pdo->prepare("
                    INSERT INTO driver_points_movements
                    (driver_id, order_id, setting_id, movement_type, points_delta, balance_before, balance_after, movement_note, created_at)
                    VALUES
                    (:driver_id, NULL, NULL, 'negative_balance_payment', :points_delta, :balance_before, :balance_after, :movement_note, NOW())
                ");
                $movement_stmt->execute([
                    ':driver_id' => $driver_id,
                    ':points_delta' => $applied_points,
                    ':balance_before' => $balance_before,
                    ':balance_after' => $balance_after,
                    ':movement_note' => 'دفع الرصيد السالب للسائق رقم #' . $payment_id,
                ]);
            }

            $complete_stmt = $conn_pdo->prepare("
                UPDATE driver_points_payment_history
                SET status = 'completed',
                    tran_ref = COALESCE(:tran_ref, tran_ref),
                    payment_response = :payment_response,
                    updated_at = NOW()
                WHERE id = :payment_id AND status = 'pending'
            ");
            $complete_stmt->execute([
                ':tran_ref' => $tran_ref ?: null,
                ':payment_response' => $responseBlob,
                ':payment_id' => $payment_id,
            ]);

            $conn_pdo->commit();
            return ['ok' => true, 'applied' => ($applied_points > 0), 'already_completed' => false];
        } catch (PDOException $e) {
            if ($conn_pdo->inTransaction()) {
                $conn_pdo->rollBack();
            }
            error_log('driver_points_payment_settle: ' . $e->getMessage());
            return ['ok' => false, 'applied' => false, 'already_completed' => false, 'message' => 'database_error'];
        }
    }
}
