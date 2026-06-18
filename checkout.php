<?php
include 'header.php';
?>

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3"><?php echo t('checkout'); ?></h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><?php echo t('checkout'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="checkout-area mt-no-text">
    <div class="container custom-container">

        <div class="row">

            <!-- Billing -->
            <div class="col-lg-7 col-12">

                <div class="checkbox-form">

                    <h3><?php echo t('shipping information'); ?></h3>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label><?php echo t('full name'); ?> *</label>
                            <input type="text"
                                   id="client_name"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label><?php echo t('phone'); ?> *</label>
                            <input type="text"
                                   id="phone"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label><?php echo t('country'); ?> *</label>
                            <input type="text"
                                   class="form-control"
                                   value="Jordan"
                                   readonly>
                        </div>

                       <div class="col-md-6 mb-3">
    <label><?php echo t('governorate'); ?> *</label>

    <select id="city" class="form-control">

        <option value="Amman"><?php echo t('Amman'); ?></option>
        <option value="Zarqa"><?php echo t('Zarqa'); ?></option>
        <option value="Irbid"><?php echo t('Irbid'); ?></option>
        <option value="Balqa"><?php echo t('Balqa'); ?></option>
        <option value="Mafraq"><?php echo t('Mafraq'); ?></option>
        <option value="Jerash"><?php echo t('Jerash'); ?></option>
        <option value="Ajloun"><?php echo t('Ajloun'); ?></option>
        <option value="Madaba"><?php echo t('Madaba'); ?></option>
        <option value="Karak"><?php echo t('Karak'); ?></option>
        <option value="Tafilah"><?php echo t('Tafilah'); ?></option>
        <option value="Ma'an"><?php echo t("Ma'an"); ?></option>
        <option value="Aqaba"><?php echo t('Aqaba'); ?> </option>

    </select>
</div>

                        <div class="col-md-12 mb-3">
                            <label><?php echo t('detailed address'); ?> *</label>

                            <textarea id="address"
                                      rows="4"
                                      class="form-control"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label><?php echo t('order notes'); ?></label>

                            <textarea id="note"
                                      rows="4"
                                      class="form-control"></textarea>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Order -->
            <div class="col-lg-5 col-12">

                <div class="your-order">

                    <h3><?php echo t('your order'); ?></h3>

                    <div class="your-order-table table-responsive">

                        <table class="table">

                            <thead>
                            <tr>
                                <th><?php echo t('product'); ?></th>
                                <th><?php echo t('total'); ?></th>
                            </tr>
                            </thead>

                            <tbody id="orderItems">
                            </tbody>

                            <tfoot>

                            <tr>
                                <th><?php echo t('sub total'); ?></th>
                                <td id="subTotal">
                                    0 JD
                                </td>
                            </tr>

                            <tr>
                                <th><?php echo t('shipping'); ?></th>
                                <td>
                                    1.00 JD
                                </td>
                            </tr>

                            <tr>
                                <th><?php echo t('total'); ?></th>
                                <td id="grandTotal">
                                    0 JD
                                </td>
                            </tr>

                            </tfoot>

                        </table>

                    </div>

                    <div class="payment-method">

                        <h5 class="mb-3">
                            <?php echo t('payment method'); ?>
                        </h5>

                        <div class="form-check mb-2">

                            <input class="form-check-input"
                                   type="radio"
                                   checked>

                            <label class="form-check-label">
                                <?php echo t('cash on delivery'); ?>
                            </label>

                        </div>

                        <button
                            type="button"
                            onclick="placeOrder()"
                            class="btn flosun-button secondary-btn black-color rounded-0 w-100 mt-4">

                            <?php echo t('place order'); ?>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<!-- Order Success Modal -->
<div class="modal flosun-modal fade" id="orderSuccessModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content checkout-success-modal">
            <div class="modal-body text-center">
                <div class="checkout-success-icon">
                    <i class="fa fa-check"></i>
                </div>
                <h4 class="checkout-success-title"><?php echo t('order placed successfully'); ?></h4>
                <p class="checkout-success-message">
                    <?php echo t('order_id'); ?>: <strong id="successOrderId">#0</strong><br>
                    <?php echo t('total'); ?>: <strong id="successOrderTotal">0.00 JD</strong>
                </p>
                <button type="button" class="btn flosun-button secondary-btn black-color rounded-0 w-100" id="orderSuccessBtn">
                    <?php echo t('my_orders'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Order Error Modal -->
<div class="modal flosun-modal fade" id="orderErrorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content checkout-error-modal">
            <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
                <span class="close-icon" aria-hidden="true">×</span>
            </button>
            <div class="modal-body text-center">
                <div class="checkout-error-icon">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <h4 class="checkout-error-title"><?php echo t('error_occurred'); ?></h4>
                <p class="checkout-error-message" id="orderErrorMessage"></p>
                <button type="button" class="btn flosun-button secondary-btn theme-color rounded-0 w-100" data-bs-dismiss="modal">
                    <?php echo t('ok'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-success-modal,
.checkout-error-modal {
    border-radius: 12px;
    overflow: hidden;
    border: none;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
}

.checkout-success-modal .modal-body,
.checkout-error-modal .modal-body {
    padding: 42px 32px 32px;
}

.checkout-success-icon,
.checkout-error-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.checkout-success-icon {
    background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
}

.checkout-error-icon {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
}

.checkout-success-icon i,
.checkout-error-icon i {
    font-size: 36px;
    color: #fff;
}

.checkout-success-title,
.checkout-error-title {
    margin-bottom: 14px;
    font-weight: 700;
    color: #333;
    font-size: 22px;
}

.checkout-success-message,
.checkout-error-message {
    margin-bottom: 28px;
    color: #666;
    font-size: 15px;
    line-height: 1.7;
}

.checkout-success-message strong,
.checkout-error-message strong {
    color: #222;
}
</style>

<?php include 'footer.php'; ?>

<script>

(function () {
    'use strict';

    let user = null;

    try {
        user = JSON.parse(localStorage.getItem('user_data') || 'null');
    } catch (e) {
        user = null;
    }

    if (!user || !(user.id || user.user_id)) {
        window.location.href = 'login.php?return_url=checkout.php';
        return;
    }

    document.getElementById('client_name').value = user.name || '';
    document.getElementById('phone').value = user.phone || '';

    loadOrder();

    window.placeOrder = placeOrder;

    document.getElementById('orderSuccessBtn').addEventListener('click', function () {
        if (window.checkoutSuccessOrderId) {
            window.location.href = 'my-orders.php?success=' + window.checkoutSuccessOrderId;
        } else {
            window.location.href = 'my-orders.php';
        }
    });
})();

function showOrderSuccessModal(orderId, total) {
    window.checkoutSuccessOrderId = orderId;
    document.getElementById('successOrderId').textContent = '#' + orderId;
    document.getElementById('successOrderTotal').textContent = parseFloat(total).toFixed(2) + ' JD';

    const modalEl = document.getElementById('orderSuccessModal');
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    } else if (typeof $ !== 'undefined' && $.fn.modal) {
        $(modalEl).modal('show');
    }
}

function showOrderErrorModal(message) {
    document.getElementById('orderErrorMessage').textContent = message || '<?php echo addslashes(t('error_occurred')); ?>';

    const modalEl = document.getElementById('orderErrorModal');
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    } else if (typeof $ !== 'undefined' && $.fn.modal) {
        $(modalEl).modal('show');
    }
}

function loadOrder(){

    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let html = '';
    let subtotal = 0;
    const shipping = 1;

    if (!Array.isArray(cart) || cart.length === 0) {
        html = `
        <tr>
            <td colspan="2" class="text-center">
                <?php echo t('cart empty'); ?>
            </td>
        </tr>
        `;

        document.getElementById('orderItems').innerHTML = html;
        document.getElementById('subTotal').innerHTML = '0.00 JD';
        document.getElementById('grandTotal').innerHTML = shipping.toFixed(2) + ' JD';
        return;
    }

    cart.forEach(item => {
        let price = parseFloat(item.price) || 0;
        let qty = parseInt(item.qty || item.quantity || 1, 10);
        let rowTotal = price * qty;

        subtotal += rowTotal;

        html += `
        <tr>
            <td>
                ${item.name || ''}
                × ${qty}
            </td>
            <td>
                ${rowTotal.toFixed(2)} JD
            </td>
        </tr>
        `;
    });

    document.getElementById('orderItems').innerHTML = html;
    document.getElementById('subTotal').innerHTML = subtotal.toFixed(2) + ' JD';
    document.getElementById('grandTotal').innerHTML = (subtotal + shipping).toFixed(2) + ' JD';
}
function placeOrder() {

    let user = null;
    try {
        user = JSON.parse(localStorage.getItem('user_data') || 'null');
    } catch (e) {
        user = null;
    }

    if (!user || !(user.id || user.user_id)) {
        window.location.href = 'login.php?return_url=checkout.php';
        return;
    }

    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    if (cart.length === 0) {
        showOrderErrorModal('<?php echo addslashes(t('cart empty')); ?>');
        return;
    }

    let clientName = document.getElementById('client_name').value.trim();
    let phone = document.getElementById('phone').value.trim();
    let city = document.getElementById('city').value.trim();
    let address = document.getElementById('address').value.trim();
    let note = document.getElementById('note').value.trim();

    if (!clientName || !phone || !city || !address) {
        showOrderErrorModal('<?php echo addslashes(t('please_fill_all_fields')); ?>');
        return;
    }

    let subtotal = 0;
    let shipping = 1;

    cart.forEach(item => {
        subtotal += parseFloat(item.price) * parseInt(item.qty || item.quantity || 1, 10);
    });

    let total = subtotal + shipping;

    let formData = new FormData();

    formData.append('client_id', user.id || user.user_id);
    formData.append('user_id', user.id || user.user_id);
    formData.append('client_name', clientName);
    formData.append('phone', phone);
    formData.append('country', 'Jordan');
    formData.append('city', city);
    formData.append('address', address);
    formData.append('note', note);
    formData.append('payment_method_id', 1);
    formData.append('total', total.toFixed(2));
    formData.append('order_details', JSON.stringify(
        cart.map(item => ({
            product_id: item.id || item.product_id,
            price: parseFloat(item.price),
            quantity: parseInt(item.qty || item.quantity || 1, 10)
        }))
    ));

    fetch(API_BASE + 'create_order.php', {
        method: 'POST',
        body: formData
    })
    .then(async res => {
        const data = await res.json().catch(() => null);
        if (!res.ok || !data) {
            throw new Error((data && data.message) ? data.message : ('HTTP ' + res.status));
        }
        return data;
    })
    .then(res => {

        if (res.status === 'success') {
            localStorage.removeItem('cart');
            if (typeof loadMiniCart === 'function') {
                loadMiniCart();
            }
            showOrderSuccessModal(res.order_id, res.total);
        } else {
            showOrderErrorModal(res.message || '<?php echo addslashes(t('error_occurred')); ?>');
        }

    })
    .catch(err => {
        console.error(err);
        showOrderErrorModal(err.message || '<?php echo addslashes(t('error_occurred')); ?>');
    });
}

</script>