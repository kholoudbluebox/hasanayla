<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" id="pageTitle" data-translate="users_management"><?php echo t('users_management'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li id="breadcrumbCategory" data-translate="users_management"><?php echo t('users_management'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    
    <!-- Users Management Wrapper Start -->
    <div class="my-account-wrapper mt-no-text">
        <div class="container container-default-2 custom-area">
            <div class="row">
                <div class="col-lg-12 col-custom">
                    <!-- Users Management Page Start -->
                    <div class="myaccount-page-wrapper">
                        <div class="myaccount-content">
                            <!-- Header with title and add button -->
                            <div class="category-table-header">
                                <h3 data-translate="users_management"><?php echo t('users_management'); ?></h3>
                                <button class="add-category-btn" id="addUserBtn" data-translate-btn="add">
                                    <i class="fa fa-plus"></i> <span><?php echo t('add'); ?></span>
                                </button>
                            </div>

                            <div class="users-list-toolbar" style="margin-bottom: 18px;">
                                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: center; margin-bottom: 12px;">
                                    <button type="button" id="listModeUsersBtn" class="users-list-mode-btn active" data-translate-label="users">مستخدمين</button>
                                    <button type="button" id="listModeDriversBtn" class="users-list-mode-btn" data-translate-label="drivers">سائقين</button>
                                </div>
                                <div id="usersListJobChips" style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; min-height: 40px;"></div>
                            </div>
                            
                            <!-- Table container -->
                            <div class="table-container">
                                <table class="table table-striped table-bordered" id="usersTable" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th data-translate="name"><?php echo t('name'); ?></th>
                                            <th data-translate="phone_number"><?php echo t('phone_number'); ?></th>
                                            <th data-translate="section"><?php echo t('section'); ?></th>
                                            <th data-translate="user_type"><?php echo t('user_type') ?: 'User Type'; ?></th>
                                            <th data-translate="status"><?php echo t('status'); ?></th>
                                            <th style = "justify-items: center;" data-translate="actions"><?php echo t('actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- Users Management Page End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Users Management Wrapper End -->

    <!-- Add User Modal -->
    <div id="addUserModal" class="payment-modal" style="display: none;">
        <div class="payment-modal-content" style="max-width: 600px; max-height: 90vh; overflow-y: auto; border-radius: 16px;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeAddUserModal">&times;</span>
                <div id="addUserModalTitle" data-translate="add_user"><?php echo t('add_user'); ?></div>
            </div>
            <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
                <form id="addUserForm">
                    <div class="row" style="margin: 0 -10px;">
                        <!-- Section/Job Field - first field -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="section"><?php echo t('section'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; z-index: 1;">work</i>
                                <select id="userJobId" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" required>
                                    <option value=""><?php echo t('select_section'); ?></option>
                                    <!-- Options will be loaded dynamically -->
                                </select>
                            </div>
                        </div>

                        <!-- Optional profile image (under section) -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label id="addUserImageLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">الصورة الشخصية (اختياري)</label>
                            <input type="file" id="userImage" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">
                        </div>

                        <!-- Name Field - col-6 -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="name"><?php echo t('name'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">person</i>
                                <input type="text" id="userName" data-translate-placeholder="name" placeholder="<?php echo t('name'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        
                        <!-- Phone Field - col-6 -->
                        <div class="col-md-6" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="phone_number"><?php echo t('phone_number'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">phone</i>
                                <input type="text" id="userPhone" data-translate-placeholder="phone_number" placeholder="<?php echo t('phone_number'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        
                        <!-- Password Field - col-6 -->
                        <div class="col-md-6" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="password"><?php echo t('password'); ?></label>
                            <div style="position: relative;">
                                <input type="password" id="userPassword" data-translate-placeholder="password" placeholder="<?php echo t('password'); ?>" style="width: 100%; padding: 12px 40px 12px 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                                <i class="fa fa-eye password-toggle" id="toggleUserPassword" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1;"></i>
                            </div>
                        </div>

                        <!-- Driver Car Number Field - shown for drivers only -->
                        <div class="col-md-6 driver-only-field" id="addCarNumberContainer" style="padding: 0 10px; margin-bottom: 20px; display: none;">
                            <label id="addUserCarNumberLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">Car Number</label>
                            <input type="text" id="userCarNumber" placeholder="Car Number" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                        </div>

                        <!-- Driver Car Type Field - shown for drivers only -->
                        <div class="col-md-6 driver-only-field" id="addCarTypeContainer" style="padding: 0 10px; margin-bottom: 20px; display: none;">
                            <label id="addUserCarTypeLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">Car Type</label>
                            <input type="text" id="userCarType" placeholder="Car Type" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                        </div>
                    </div>
                    
                    <div id="addUserError" style="color: #f44336; font-size: 13px; margin-top: 16px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
                </form>
            </div>
            <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
                <button id="cancelAddUserBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button id="submitAddUserBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);" data-translate="add_user"><?php echo t('add_user'); ?></button>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="payment-modal" style="display: none;">
        <div class="payment-modal-content" style="max-width: 600px; max-height: 90vh; overflow-y: auto; border-radius: 16px;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeEditUserModal">&times;</span>
                <div id="editUserModalTitle" data-translate="edit_user"><?php echo t('edit_user'); ?></div>
            </div>
            <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
                <form id="editUserForm">
                    <input type="hidden" id="editUserId" value="">
                    <div class="row" style="margin: 0 -10px;">
                        <input type="hidden" id="editCurrentUserTypeId" value="">

                        <!-- Section/Job Field - first field -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="section"><?php echo t('section'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; z-index: 1;">work</i>
                                <select id="editUserJobId" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" required>
                                    <option value=""><?php echo t('select_section'); ?></option>
                                    <!-- Options will be loaded dynamically -->
                                </select>
                            </div>
                        </div>

                        <!-- Edit profile image -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label id="editUserImageLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">الصورة الشخصية الحالية</label>
                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <img id="editUserImagePreview" src="" alt="User image" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 1px solid #e0e0e0; background: #f5f5f5;">
                                <input type="file" id="editUserImage" accept="image/*" style="flex: 1; min-width: 220px; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">
                            </div>
                        </div>

                        <!-- Name Field - col-6 -->
                        <div class="col-md-12" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="name"><?php echo t('name'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">person</i>
                                <input type="text" id="editUserName" data-translate-placeholder="name" placeholder="<?php echo t('name'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        
                        <!-- Phone Field - col-6 -->
                        <div class="col-md-6" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="phone_number"><?php echo t('phone_number'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">phone</i>
                                <input type="text" id="editUserPhone" data-translate-placeholder="phone_number" placeholder="<?php echo t('phone_number'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        
                        <!-- Password Field - col-6 (optional) -->
                        <div class="col-md-6" style="padding: 0 10px; margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="password"><?php echo t('password'); ?> <small style="color: #999;">(<?php echo t('optional'); ?>)</small></label>
                            <div style="position: relative;">
                                <input type="password" id="editUserPassword" data-translate-placeholder="password" placeholder="<?php echo t('password'); ?>" style="width: 100%; padding: 12px 40px 12px 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                                <i class="fa fa-eye password-toggle" id="toggleEditUserPassword" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1;"></i>
                            </div>
                        </div>
                        
                        <!-- Driver Car Number Field - shown for drivers only -->
                        <div class="col-md-6 driver-only-field" id="editCarNumberContainer" style="padding: 0 10px; margin-bottom: 20px; display: none;">
                            <label id="editUserCarNumberLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">Car Number</label>
                            <input type="text" id="editUserCarNumber" placeholder="Car Number" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                        </div>

                        <!-- Driver Car Type Field - shown for drivers only -->
                        <div class="col-md-6 driver-only-field" id="editCarTypeContainer" style="padding: 0 10px; margin-bottom: 20px; display: none;">
                            <label id="editUserCarTypeLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">Car Type</label>
                            <input type="text" id="editUserCarType" placeholder="Car Type" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                        </div>
                    </div>
                    
                    <!-- Status Toggle Switch -->
                    <div class="row" style="margin: 0 -10px; margin-bottom: 20px;">
                        <div class="col-md-12" style="padding: 0 10px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="status"><?php echo t('status'); ?></label>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <label class="toggle-switch" style="margin: 0;">
                                    <input type="checkbox" id="editUserIsActive" data-translate-toggle="status">
                                    <span class="toggle-slider"></span>
                                </label>
                                <span id="editUserStatusText" style="font-size: 14px; color: #666;"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="editUserError" style="color: #f44336; font-size: 13px; margin-top: 16px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
                </form>
            </div>
            <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
                <button id="cancelEditUserBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button id="submitEditUserBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);" data-translate="update"><?php echo t('update'); ?></button>
            </div>
        </div>
    </div>

    <!-- Convert User Type Modal -->
    <div id="convertUserTypeModal" class="payment-modal" style="display: none;">
        <div class="payment-modal-content" style="max-width: 500px; border-radius: 16px;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeConvertUserTypeModal">&times;</span>
                <div id="convertUserTypeModalTitle" data-translate="convert_user_type"><?php echo t('convert_user_type') ?: 'Convert User Type'; ?></div>
            </div>
            <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
                <input type="hidden" id="convertUserId" value="">
                <input type="hidden" id="convertCurrentTypeId" value="">
                
                <div style="margin-bottom: 20px;">
                    <p style="font-size: 14px; color: #666; margin-bottom: 15px;" id="convertUserInfo"></p>
                    
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666; font-weight: 500;" data-translate="new_user_type"><?php echo t('new_user_type') ?: 'New User Type'; ?></label>
                    <select id="convertNewTypeId" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">
                        <option value=""><?php echo t('select_user_type') ?: 'Select User Type'; ?></option>
                        <!-- Options will be loaded dynamically -->
                    </select>
                </div>
                
                <!-- Category selection - only shown when converting to user type 2 (employee) -->
                <div id="convertCategoryContainer" style="margin-bottom: 20px; display: none;">
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666; font-weight: 500;" data-translate="select_category"><?php echo t('select_category') ?: 'Select Category'; ?></label>
                    <select id="convertJobId" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">
                        <option value=""><?php echo t('select_category') ?: 'Select Category'; ?></option>
                        <!-- Options will be loaded dynamically -->
                    </select>
                </div>
                
                <div id="convertUserTypeError" style="color: #f44336; font-size: 13px; margin-top: 16px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
            </div>
            <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
                <button id="cancelConvertUserTypeBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button id="submitConvertUserTypeBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);" data-translate="convert"><?php echo t('convert') ?: 'Convert'; ?></button>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

<!-- Material Icons CSS -->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css'>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<?php include 'footer.php'; ?>
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    .my-account-wrapper {
        min-height: 60vh;
        padding-bottom: 80px;
    }
    
    .myaccount-content {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .category-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .category-table-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }
    
    .add-category-btn {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .add-category-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }

    .users-list-mode-btn {
        padding: 10px 28px;
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        background: #fff;
        color: #333;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .users-list-mode-btn:hover {
        border-color: #4caf50;
        color: #2e7d32;
    }
    .users-list-mode-btn.active:hover {
        color: #fff !important;
        border-color: transparent !important;
    }
    .users-list-mode-btn.active {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.35);
    }
    .job-filter-chip {
        padding: 8px 18px;
        border-radius: 999px;
        border: 1px solid #cfd8dc;
        background: #fafafa;
        color: #333;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .job-filter-chip:hover {
        border-color: #4caf50;
        background: #f1f8e9;
    }
    .job-filter-chip-active {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff !important;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(76, 175, 80, 0.35);
    }
    .job-filter-chip-active:hover {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%) !important;
        color: #fff !important;
        border-color: transparent !important;
    }
    
    .table-container {
        overflow-x: auto;
        margin: 0 auto;
        padding: 0;
        border-radius: 8px;
        overflow: visible;
        border: 1px solid #dee2e6;
        max-width: 100%;
    }
    .table-container .dataTables_wrapper {
        overflow: visible;
    }
    .table-container .dataTables_info,
    .table-container .dataTables_length,
    .table-container .dataTables_filter {
        margin-top: 12px;
        margin-bottom: 8px;
    }
    .table-container .dataTables_paginate {
        margin-top: 12px;
        margin-bottom: 8px;
    }
    
    table.dataTable {
        width: 100% !important;
        margin: 0 auto !important;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        border: none !important;
    }
    
    table.dataTable thead th,
    table.dataTable tbody td {
        text-align: center !important;
    }
    
    table.dataTable thead th {
        border: none !important;
        border-bottom: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        padding: 12px 15px !important;
    }
    
    table.dataTable thead th:last-child {
        border-right: none !important;
    }
    
    table.dataTable tbody td {
        border: none !important;
        border-bottom: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        padding: 12px 15px !important;
    }
    
    table.dataTable tbody td:last-child {
        border-right: none !important;
    }
    
    table.dataTable tbody tr:last-child td {
        border-bottom: none !important;
    }
    
    table.dataTable tbody tr:hover {
        background-color: #f8f9fa !important;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-self: center;
    }
    
    .btn-edit {
        padding: 6px 12px;
        background: #2196F3;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .btn-edit:hover {
        background: #1976D2;
        transform: translateY(-1px);
    }
    
    .btn-convert {
        padding: 6px 12px;
        background: #ff9800;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .btn-convert:hover {
        background: #f57c00;
        transform: translateY(-1px);
    }
    
    /* Toggle Switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }
    
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }
    
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    
    input:checked + .toggle-slider {
        background-color: #4caf50;
    }
    
    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }
    
    input:disabled + .toggle-slider {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Modal Styles */
    .payment-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }
    
    .payment-modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .payment-modal-header {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        padding: 20px;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }
    
    /* Material Icons Support */
    .material-icons {
        font-family: 'Material Icons' !important;
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        speak: none;
        text-rendering: optimizeLegibility;
    }
    
    /* Ensure Material Icons work in RTL */
    html[dir="rtl"] .material-icons {
        font-family: 'Material Icons' !important;
        direction: ltr;
    }
    
    /* RTL Support */
    html[dir="rtl"] .category-table-header {
        flex-direction: row-reverse;
    }
    
    html[dir="rtl"] .add-category-btn {
        flex-direction: row-reverse;
    }
    
    /* Password toggle icon styles */
    .password-toggle {
        transition: color 0.3s ease;
    }
    
    .password-toggle:hover {
        color: #7da04c !important;
    }
    
    /* RTL support for password toggle */
    html[dir="rtl"] .password-toggle {
        right: auto !important;
        left: 14px !important;
    }
    
    html[dir="rtl"] #userPassword,
    html[dir="rtl"] #editUserPassword {
        padding-right: 12px !important;
        padding-left: 40px !important;
    }
    
    /* Modern Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999 !important;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 400px;
    }
    
    html[dir="rtl"] .toast-container {
        right: auto;
        left: 20px;
    }
    
    .toast {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        animation: toastSlideIn 0.3s ease-out;
        border-left: 4px solid #4caf50;
        z-index: 99999 !important;
        position: relative;
    }
    
    .toast.toast-success {
        border-left-color: #4caf50;
    }
    
    .toast.toast-error {
        border-left-color: #f44336;
    }
    
    .toast.toast-warning {
        border-left-color: #ff9800;
    }
    
    .toast.toast-info {
        border-left-color: #2196F3;
    }
    
    @keyframes toastSlideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    html[dir="rtl"] .toast {
        animation: toastSlideInRTL 0.3s ease-out;
    }
    
    @keyframes toastSlideInRTL {
        from {
            transform: translateX(-400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .toast-icon {
        font-size: 24px;
        flex-shrink: 0;
    }
    
    .toast-success .toast-icon {
        color: #4caf50;
    }
    
    .toast-error .toast-icon {
        color: #f44336;
    }
    
    .toast-warning .toast-icon {
        color: #ff9800;
    }
    
    .toast-info .toast-icon {
        color: #2196F3;
    }
    
    .toast-content {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 600;
        font-size: 14px;
        color: #333;
        margin-bottom: 4px;
    }
    
    .toast-message {
        font-size: 13px;
        color: #666;
        line-height: 1.4;
    }
    
    .toast-close {
        background: none;
        border: none;
        color: #999;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    
    .toast-close:hover {
        background: #f5f5f5;
        color: #333;
    }
    
    .toast.hiding {
        animation: toastSlideOut 0.3s ease-in forwards;
    }
    
    @keyframes toastSlideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    html[dir="rtl"] .toast.hiding {
        animation: toastSlideOutRTL 0.3s ease-in forwards;
    }
    
    @keyframes toastSlideOutRTL {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-400px);
            opacity: 0;
        }
    }
</style>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP
    const API_BASE = "<?php echo API_BASE; ?>";
    
    // Store DataTable instance
    var usersTable = null;
    var jobsList = [];
    var DRIVER_USER_TYPE_ID = 5;
    var driverJobIds = [];
    /** 'users' = staff (types 2,4), non-driver jobs; 'drivers' = type 5, internal/external job only */
    var listMode = 'users';
    /** Users: null = all non-driver sections; number = filter by job_id. Drivers: null = all drivers; number = filter by driver job_id */
    var listFilterJobId = null;

    function buildUsersListAjaxData() {
        var d = {};
        if (listMode === 'users') {
            d.user_type_ids = '2,4';
            if (listFilterJobId) {
                d.job_id = listFilterJobId;
            } else if (driverJobIds.length > 0) {
                d.exclude_job_ids = driverJobIds.join(',');
            }
        } else {
            d.user_type_ids = '5';
            if (listFilterJobId) {
                d.job_id = listFilterJobId;
            }
        }
        return d;
    }

    function refreshListJobChips() {
        var $wrap = $('#usersListJobChips');
        if (!$wrap.length) {
            return;
        }
        $wrap.empty();
        if (!jobsList.length) {
            return;
        }
        if (listMode === 'users') {
            var allLabel = getUsersFilterLabel('all');
            var allBtn = $('<button type="button" class="job-filter-chip"></button>')
                .attr('data-list-filter-job', '')
                .text(allLabel);
            if (!listFilterJobId) {
                allBtn.addClass('job-filter-chip-active');
            }
            $wrap.append(allBtn);
            jobsList.forEach(function(job) {
                if (isDriverJob(job.id)) {
                    return;
                }
                var chip = $('<button type="button" class="job-filter-chip"></button>')
                    .attr('data-list-filter-job', job.id)
                    .text(getLocalizedJobName(job.job_name) || ('#' + job.id));
                if (listFilterJobId && parseInt(listFilterJobId, 10) === parseInt(job.id, 10)) {
                    chip.addClass('job-filter-chip-active');
                }
                $wrap.append(chip);
            });
        } else {
            var driverAllLabel = getUsersFilterLabel('all');
            var driverAllBtn = $('<button type="button" class="job-filter-chip"></button>')
                .attr('data-list-filter-job', '')
                .text(driverAllLabel);
            if (!listFilterJobId) {
                driverAllBtn.addClass('job-filter-chip-active');
            }
            $wrap.append(driverAllBtn);
            jobsList.forEach(function(job) {
                if (!isDriverJob(job.id)) {
                    return;
                }
                var chip = $('<button type="button" class="job-filter-chip"></button>')
                    .attr('data-list-filter-job', job.id)
                    .text(getLocalizedJobName(job.job_name) || ('#' + job.id));
                if (listFilterJobId && parseInt(listFilterJobId, 10) === parseInt(job.id, 10)) {
                    chip.addClass('job-filter-chip-active');
                }
                $wrap.append(chip);
            });
        }
    }

    function populateAddUserJobSelectFromMode() {
        var $select = $('#userJobId');
        if (!$select.length) {
            return;
        }
        var selectSectionText = getTranslation('select_section') || 'Select Section';
        $select.empty();
        $select.append('<option value="">' + selectSectionText + '</option>');
        if (listMode === 'users') {
            jobsList.forEach(function(job) {
                if (!isDriverJob(job.id)) {
                    $select.append('<option value="' + job.id + '">' + getLocalizedJobName(job.job_name) + '</option>');
                }
            });
        } else {
            jobsList.forEach(function(job) {
                if (isDriverJob(job.id)) {
                    $select.append('<option value="' + job.id + '">' + getLocalizedJobName(job.job_name) + '</option>');
                }
            });
        }
    }

    function populateEditUserJobSelect(userData) {
        var $select = $('#editUserJobId');
        var selectSectionText = getTranslation('select_section') || 'Select Section';
        $select.empty();
        $select.append('<option value="">' + selectSectionText + '</option>');
        var added = {};
        function addJobOption(job) {
            if (!job || added[job.id]) {
                return;
            }
            added[job.id] = true;
            $select.append('<option value="' + job.id + '">' + getLocalizedJobName(job.job_name) + '</option>');
        }
        if (listMode === 'users') {
            jobsList.forEach(function(job) {
                if (!isDriverJob(job.id)) {
                    addJobOption(job);
                }
            });
        } else {
            jobsList.forEach(function(job) {
                if (isDriverJob(job.id)) {
                    addJobOption(job);
                }
            });
        }
        if (userData && userData.job_id) {
            var current = jobsList.find(function(j) { return parseInt(j.id, 10) === parseInt(userData.job_id, 10); });
            if (current) {
                addJobOption(current);
            }
        }
        $select.val(userData && userData.job_id ? userData.job_id : '');
    }

    function setListMode(mode) {
        listMode = mode === 'drivers' ? 'drivers' : 'users';
        $('#listModeUsersBtn').toggleClass('active', listMode === 'users');
        $('#listModeDriversBtn').toggleClass('active', listMode === 'drivers');
        listFilterJobId = null;
        refreshListJobChips();
        populateAddUserJobSelectFromMode();
        if (usersTable) {
            fetchUsers();
        } else {
            loadUsersThenInitTable();
        }
    }

    function updateUsersFilterTranslations() {
        $('#listModeUsersBtn').text(getUsersFilterLabel('users'));
        $('#listModeDriversBtn').text(getUsersFilterLabel('drivers'));
        refreshListJobChips();
    }

    function getUsersFilterLabel(key) {
        var lang = getCurrentLang();
        var labels = {
            en: {
                users: 'Users',
                drivers: 'Drivers',
                all: 'All'
            },
            ar: {
                users: 'مستخدمين',
                drivers: 'سائقين',
                all: 'الكل'
            }
        };
        return (labels[lang] && labels[lang][key]) || (labels.en[key] || key);
    }

    function getLocalizedJobName(jobName) {
        var raw = String(jobName || '').trim();
        if (!raw) return raw;
        if (getCurrentLang() !== 'en') return raw;

        // UI fallback translation when DB stores only Arabic names.
        var enMap = {
            'البلالين': 'Balloons',
            'الحفلات': 'Parties',
            'المزارع': 'Farm',
            'الطباعة': 'Printing',
            'الاطفال': 'Kids',
            'الداخلي': 'Internal',
            'النظافة': 'Cleaning',
            'الضيافة': 'Hospitality',
            'الأطفال': 'Kids',
            'الورد': 'Flowers',
            'الزوار': 'Visitors',
            'سائق': 'Driver',
            'سائق خارجي': 'External Driver',
            'سائق داخلي': 'Internal Driver'
        };
        return enMap[raw] || raw;
    }
    
    // Check user access - only admin (user_type_id = 1) can access
    function checkUserAccess() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            window.location.href = 'login.php';
            return false;
        }
        
        var userData = JSON.parse(userDataStr);
        
        // Check if user is active
        if (userData.is_active === 0) {
            localStorage.removeItem('user_data');
            var currentLang = localStorage.getItem('language') || 'ar';
            var message = currentLang === 'ar' 
                ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                : 'Your account has been deactivated. Please contact the administrator.';
            alert(message);
            window.location.href = 'login.php';
            return false;
        }
        
        if (userData.user_type_id != 1) {
            window.location.href = 'index.php';
            return false;
        }
        
        return userData;
    }
    
    // Get current language
    function getCurrentLang() {
        if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
            return window.TranslationSystem.getCurrentLang();
        }
        return localStorage.getItem('language') || 'en';
    }
    
    // Get translation
    function getTranslation(key, fallback) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            try {
                var translated = window.TranslationSystem.translate(key);
                // If translation returns the same key (meaning not found), return fallback or key
                if (translated === key || translated === undefined || translated === null) {
                    return fallback || key;
                }
                return translated;
            } catch(e) {
                console.error('Error translating key:', key, e);
                return fallback || key;
            }
        }
        // If TranslationSystem not available, return fallback or key
        return fallback || key;
    }
    
    // Helper function to get translated text or fallback
    function getTranslatedText(key, fallback) {
        // Hardcoded translations for common keys
        var currentLang = getCurrentLang();
        var hardcodedTranslations = {
            'en': {
                'convert_user_type': 'Convert User Type',
                'user_type_updated_successfully': 'User type updated successfully',
                'convert_user_type_for': 'Convert user type for',
                'current_type': 'Current Type',
                'new_user_type': 'New User Type',
                'select_user_type': 'Select User Type',
                'convert': 'Convert',
                'cancel': 'Cancel',
                'converting': 'Converting...'
            },
            'ar': {
                'convert_user_type': 'تحويل نوع المستخدم',
                'user_type_updated_successfully': 'تم تحديث نوع المستخدم بنجاح',
                'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                'current_type': 'النوع الحالي',
                'new_user_type': 'نوع المستخدم الجديد',
                'select_user_type': 'اختر نوع المستخدم',
                'convert': 'تحويل',
                'cancel': 'إلغاء',
                'converting': 'جاري التحويل...'
            }
        };
        
        // Check hardcoded translations first
        if (hardcodedTranslations[currentLang] && hardcodedTranslations[currentLang][key]) {
            return hardcodedTranslations[currentLang][key];
        }
        
        // Wait a bit for TranslationSystem to be ready if it's not available yet
        if (!window.TranslationSystem || typeof window.TranslationSystem.translate !== 'function') {
            // If TranslationSystem not ready, return fallback
            return fallback || key;
        }
        
        var translated = getTranslation(key, fallback);
        // If translation returns the key itself (meaning not found), use fallback
        if (translated === key && fallback) {
            return fallback;
        }
        // If translation is undefined or null, use fallback
        if (!translated && fallback) {
            return fallback;
        }
        // If translation still has underscore, use fallback
        if (translated && translated.indexOf('_') !== -1 && fallback) {
            return fallback;
        }
        return translated || fallback || key;
    }
    
    // Modern Toast Notification Function
    function showToast(message, type, title) {
        type = type || 'success'; // success, error, warning, info
        
        // Check if message is a translation key and translate it
        // If message looks like a translation key (contains underscores and is lowercase), try to translate it
        if (message && typeof message === 'string' && message.indexOf('_') !== -1) {
            var keyPattern = /^[a-z_]+$/;
            if (keyPattern.test(message)) {
                // Looks like a translation key, try to translate it
                var translatedMsg = getTranslation(message);
                // If translation returns the key itself, it means translation not found
                // In that case, keep the original message (which might have a fallback already)
                if (translatedMsg !== message) {
                    message = translatedMsg;
                }
            }
        }
        
        if (!title) {
            // Get translated titles based on type
            if (type === 'success') {
                title = getTranslatedText('success', 'Success');
            } else if (type === 'error') {
                title = getTranslatedText('error', 'Error');
            } else if (type === 'warning') {
                title = getTranslatedText('warning', 'Warning');
            } else {
                title = getTranslatedText('info', 'Info');
            }
        }
        
        var icon = type === 'success' ? '<i class="fa fa-check-circle"></i>' :
                   type === 'error' ? '<i class="fa fa-exclamation-circle"></i>' :
                   type === 'warning' ? '<i class="fa fa-exclamation-triangle"></i>' :
                   '<i class="fa fa-info-circle"></i>';
        
        var toastId = 'toast_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        var toastHtml = `
            <div id="${toastId}" class="toast toast-${type}">
                <div class="toast-icon">${icon}</div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" onclick="closeToast('${toastId}')">&times;</button>
            </div>
        `;
        
        var $container = $('#toastContainer');
        if ($container.length === 0) {
            $container = $('<div id="toastContainer" class="toast-container"></div>').appendTo('body');
        }
        
        // Ensure container is visible
        $container.css({
            'display': 'flex',
            'z-index': '99999'
        });
        
        $container.append(toastHtml);
        
        // Force show the toast
        $('#' + toastId).css({
            'display': 'flex',
            'opacity': '1',
            'visibility': 'visible'
        });
        
        // Auto close after 5 seconds
        setTimeout(function() {
            closeToast(toastId);
        }, 5000);
    }
    
    // Close toast function
    window.closeToast = function(toastId) {
        var $toast = $('#' + toastId);
        if ($toast.length) {
            $toast.addClass('hiding');
            setTimeout(function() {
                $toast.remove();
            }, 300);
        }
    };
    
    // Load users from API then initialize DataTable with that data (so pagination is created correctly)
    function loadUsersThenInitTable() {
        fetchJobs().then(function() {
            $.ajax({
                url: API_BASE + 'users_fetch_api.php',
                type: 'POST',
                data: buildUsersListAjaxData(),
                dataType: 'json',
                success: function(response) {
                    var users = [];
                    if (response && response.status === 'success' && Array.isArray(response.data)) {
                        users = response.data;
                    } else if (Array.isArray(response)) {
                        users = response;
                    }
                    var usersWithJobs = users.map(function(user) {
                        var job = jobsList.find(function(j) { return j.id == user.job_id; });
                        user.job_name = job ? getLocalizedJobName(job.job_name) : null;
                        return user;
                    });
                    initializeDataTable(usersWithJobs);
                },
                error: function() {
                    initializeDataTable([]);
                }
            });
        }).catch(function() {
            $.ajax({
                url: API_BASE + 'users_fetch_api.php',
                type: 'POST',
                data: buildUsersListAjaxData(),
                dataType: 'json',
                success: function(response) {
                    var users = (response && response.data) ? response.data : [];
                    initializeDataTable(users);
                },
                error: function() {
                    initializeDataTable([]);
                }
            });
        });
    }

    // Initialize DataTable (optional initialData: if provided, table is created with data so pagination works)
    function initializeDataTable(initialData) {
        var $table = $('#usersTable');
        
        if ($table.length === 0) return;
        
        // Destroy existing instance if any
        if (usersTable) {
            usersTable.destroy();
            usersTable = null;
        }
        
        var lang = getCurrentLang();
        var languageConfig = {
            'en': {
                'emptyTable': 'No data available in table',
                'info': 'Showing _START_ to _END_ of _TOTAL_ entries',
                'infoEmpty': 'Showing 0 to 0 of 0 entries',
                'infoFiltered': '(filtered from _MAX_ total entries)',
                'lengthMenu': 'Show _MENU_ entries',
                'search': 'Search:',
                'zeroRecords': 'No matching records found',
                'paginate': {
                    'first': 'First',
                    'last': 'Last',
                    'next': 'Next',
                    'previous': 'Previous'
                }
            },
            'ar': {
                'emptyTable': 'لا توجد بيانات متاحة في الجدول',
                'info': 'عرض _START_ إلى _END_ من _TOTAL_ إدخال',
                'infoEmpty': 'عرض 0 إلى 0 من 0 إدخال',
                'infoFiltered': '(منتقاة من _MAX_ إدخال)',
                'lengthMenu': 'عرض _MENU_ إدخال',
                'search': 'بحث:',
                'zeroRecords': 'لا توجد سجلات مطابقة',
                'paginate': {
                    'first': 'الأول',
                    'last': 'الأخير',
                    'next': 'التالي',
                    'previous': 'السابق'
                }
            }
        };
        
        var tableData = (initialData && Array.isArray(initialData)) ? initialData : [];
        
        usersTable = $table.DataTable({
            'processing': true,
            'serverSide': false,
            'responsive': false,
            'paging': true,
            'pageLength': 10,
            'lengthMenu': [[10, 25, 50, 100, -1], [10, 25, 50, 100, (lang === 'ar' ? 'الكل' : 'All')]],
            'dom': '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            'language': languageConfig[lang] || languageConfig['en'],
            'order': [[0, 'asc']],
            'columns': [
                {
                    'data': 'name',
                    'title': getTranslation('name'),
                    'orderable': true,
                    'searchable': true
                },
                {
                    'data': 'phone',
                    'title': getTranslation('phone_number'),
                    'orderable': true,
                    'searchable': true
                },
                {
                    'data': 'job_name',
                    'title': getTranslation('section'),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        return data || '-';
                    }
                },
                {
                    'data': 'user_type_name',
                    'title': getTranslation('user_type') || 'User Type',
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        if (!data) {
                            // Fallback: map user_type_id to name
                            var typeId = row.user_type_id || 3;
                            var typeNames = {
                                1: getTranslation('admin') || 'Admin',
                                2: getTranslation('employee') || 'Employee',
                                3: getTranslation('client') || 'Client',
                                4: getTranslation('assistant_manager') || 'Assistant Manager',
                                5: getTranslation('driver') || 'Driver'
                            };
                            return typeNames[typeId] || '-';
                        }
                        return data;
                    }
                },
                {
                    'data': 'is_active',
                    'title': getTranslation('status'),
                    'orderable': true,
                    'searchable': false,
                    'render': function(data, type, row) {
                        if (data == 1) {
                            return '<span style="padding: 4px 12px; background: #4caf50; color: #fff; border-radius: 12px; font-size: 12px;">' + (getTranslation('active') || 'Active') + '</span>';
                        } else {
                            return '<span style="padding: 4px 12px; background: #999; color: #fff; border-radius: 12px; font-size: 12px;">' + (getTranslation('inactive') || 'Inactive') + '</span>';
                        }
                    }
                },
                {
                    'data': 'id',
                    'title': getTranslation('actions') || 'Actions',
                    'orderable': false,
                    'searchable': false,
                    'render': function(data, type, row) {
                        var editBtn = '<button class="btn-edit" data-user-id="' + data + '" data-translate-btn="edit" title="' + (getTranslation('edit') || 'Edit') + '"><i class="fa fa-edit"></i> ' + (getTranslation('edit') || 'Edit') + '</button>';
                        // Add convert button only for non-admin users (user_type_id != 1)
                        var convertBtn = '';
                        if (row.user_type_id != 1) {
                            // Use getTranslatedText with fallback to ensure proper translation
                            var convertText = getTranslatedText('convert_user_type', 'Convert User Type');
                            // If translation returns the key itself (with underscore), use fallback
                            if (convertText === 'convert_user_type' || convertText.indexOf('_') !== -1) {
                                var currentLang = getCurrentLang();
                                convertText = currentLang === 'ar' ? 'تحويل نوع المستخدم' : 'Convert User Type';
                            }
                            convertBtn = '<button class="btn-convert" data-user-id="' + data + '" data-current-type-id="' + (row.user_type_id || 3) + '" data-current-type-name="' + (row.user_type_name || '') + '" title="' + convertText + '"><i class="fa fa-exchange"></i> ' + convertText + '</button>';
                        }
                        return '<div class="action-buttons">' + editBtn + convertBtn + '</div>';
                    }
                }
            ],
            'data': tableData
        });
        
        // If no initial data was passed (e.g. language switch), fetch users to populate
        if (!initialData || initialData.length === 0) {
            fetchUsers();
        }
    }
    
    // Fetch users
    function fetchUsers() {
        // Check if usersTable is initialized
        if (!usersTable) {
            console.error('usersTable is not initialized. Cannot fetch users.');
            return;
        }
        
        $.ajax({
            url: API_BASE + 'users_fetch_api.php',
            type: 'POST',
            data: buildUsersListAjaxData(),
            dataType: 'json',
            success: function(response) {
                if (!usersTable) {
                    console.error('usersTable is not initialized in success callback.');
                    return;
                }
                
                // Handle different response formats
                var users = [];
                if (response && response.status === 'success' && Array.isArray(response.data)) {
                    users = response.data;
                } else if (Array.isArray(response)) {
                    users = response;
                }
                
                if (users.length > 0) {
                    // Fetch jobs to map job_id to job_name
                    fetchJobs().then(function() {
                        // Map job_id to job_name
                        var usersWithJobs = users.map(function(user) {
                            var job = jobsList.find(function(j) {
                                return j.id == user.job_id;
                            });
                            user.job_name = job ? getLocalizedJobName(job.job_name) : null;
                            return user;
                        });
                        
                        if (usersTable) {
                            usersTable.clear();
                            usersTable.rows.add(usersWithJobs);
                            usersTable.page.len(10);
                            usersTable.draw();
                            usersTable.page('first').draw('page');
                        }
                    }).catch(function(error) {
                        console.error('Error fetching jobs:', error);
                        // Still try to add users without job names
                        if (usersTable) {
                            usersTable.clear();
                            usersTable.rows.add(users);
                            usersTable.page.len(10);
                            usersTable.draw();
                            usersTable.page('first').draw('page');
                        }
                    });
                } else {
                    if (usersTable) {
                        usersTable.clear();
                        usersTable.draw();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching users:', error, 'Response:', xhr.responseText);
                try {
                    var errorResponse = JSON.parse(xhr.responseText);
                    if (errorResponse.error_details) {
                        console.error('Database error details:', errorResponse.error_details);
                    }
                } catch(e) {
                    // Response is not JSON, ignore
                }
                if (usersTable) {
                    usersTable.clear();
                    usersTable.draw();
                }
            }
        });
    }
    
    // Fetch jobs
    function fetchJobs() {
        return $.ajax({
            url: API_BASE + 'jobs_api.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (Array.isArray(response)) {
                    jobsList = response;
                    driverJobIds = response
                        .filter(function(job) {
                            var jobName = String(job.job_name || '').trim();
                            return jobName.indexOf('سائق') !== -1;
                        })
                        .map(function(job) {
                            return parseInt(job.id, 10);
                        })
                        .filter(function(id) {
                            return !isNaN(id);
                        });
                    populateAddUserJobSelectFromMode();
                    refreshListJobChips();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching jobs:', error);
            }
        });
    }
    
    // Fetch jobs for convert user type modal
    function fetchJobsForConvert() {
        // If jobsList is already loaded, use it
        if (jobsList && jobsList.length > 0) {
            populateConvertJobSelect(jobsList);
            return;
        }
        
        // Otherwise fetch from API
        $.ajax({
            url: API_BASE + 'jobs_api.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (Array.isArray(response) && response.length > 0) {
                    jobsList = response;
                    populateConvertJobSelect(response);
                }
            },
            error: function() {
                console.error('Error fetching jobs for convert');
            }
        });
    }
    
    // Populate job select in convert modal
    function populateConvertJobSelect(jobs) {
        const $select = $('#convertJobId');
        // Keep the first option (placeholder) and add new options
        const currentLang = getCurrentLang();
        const placeholderText = getTranslation('select_category') || (currentLang === 'ar' ? 'اختر الفئة' : 'Select Category');
        $select.find('option:not(:first)').remove();
        
        // Update placeholder text
        const firstOption = $select.find('option:first');
        if (firstOption.length && firstOption.val() === '') {
            firstOption.text(placeholderText);
        }
        
        jobs.forEach(function(job) {
            $select.append('<option value="' + job.id + '">' + getLocalizedJobName(job.job_name) + '</option>');
        });
    }
    
    // Update modal translations
    function updateUserModalTranslations() {
        // Update modal title
        var addUserText = getTranslation('add_user') || 'Add User';
        $('#addUserModalTitle').text(addUserText);
        
        // Update labels - use more specific selectors
        var nameLabel = getTranslation('name') || 'Name';
        var phoneLabel = getTranslation('phone_number') || 'Phone Number';
        var passwordLabel = getTranslation('password') || 'Password';
        var sectionLabel = getTranslation('section') || 'Section';
        var isArabicUi = getCurrentLang() === 'ar';
        var carNumberLabel = getTranslation('car_number');
        if (!carNumberLabel || carNumberLabel === 'car_number' || (isArabicUi && carNumberLabel === 'Car Number')) {
            carNumberLabel = isArabicUi ? 'رقم السيارة' : 'Car Number';
        }
        var carTypeLabel = getTranslation('car_type');
        if (!carTypeLabel || carTypeLabel === 'car_type' || (isArabicUi && carTypeLabel === 'Car Type')) {
            carTypeLabel = isArabicUi ? 'نوع السيارة' : 'Car Type';
        }
        var profileImageLabel = getCurrentLang() === 'ar' ? 'الصورة الشخصية (اختياري)' : 'Profile Image (Optional)';
        
        // Update name label - be more specific
        $('#addUserModal label[data-translate="name"]').text(nameLabel);
        $('#addUserModal label[data-translate="phone_number"]').text(phoneLabel);
        $('#addUserModal label[data-translate="password"]').text(passwordLabel);
        $('#addUserModal label[data-translate="section"]').text(sectionLabel);
        $('#addUserCarNumberLabel').text(carNumberLabel);
        $('#addUserCarTypeLabel').text(carTypeLabel);
        $('#addUserImageLabel').text(profileImageLabel);
        
        // Update placeholders
        $('#userName').attr('placeholder', nameLabel);
        $('#userPhone').attr('placeholder', phoneLabel);
        $('#userPassword').attr('placeholder', passwordLabel);
        $('#userCarNumber').attr('placeholder', carNumberLabel);
        $('#userCarType').attr('placeholder', carTypeLabel);
        
        // Update select placeholder
        var $select = $('#userJobId');
        var selectSectionText = getTranslation('select_section') || 'Select Section';
        if ($select.find('option:first').length) {
            $select.find('option:first').text(selectSectionText);
        }
        
        // Update buttons
        $('#cancelAddUserBtn').text(getTranslation('cancel') || 'Cancel');
        $('#submitAddUserBtn').text(addUserText);
    }
    
    // Open add user modal
    function openAddUserModal() {
        // Reset form
        $('#addUserForm')[0].reset();
        $('#addUserError').hide();
        
        // Update translations
        updateUserModalTranslations();
        
        // Fetch jobs if not already loaded
        if (jobsList.length === 0) {
            fetchJobs();
        } else {
            populateAddUserJobSelectFromMode();
        }

        toggleDriverFields('add');
        
        // Show modal
        $('#addUserModal').show();
    }
    
    // Submit add user
    function submitAddUser() {
        var userData = checkUserAccess();
        if (!userData) return;
        
        // Validate form
        var name = $('#userName').val().trim();
        var phone = $('#userPhone').val().trim();
        var password = $('#userPassword').val();
        var jobId = $('#userJobId').val();
        var isDriverBySection = isDriverJob($('#userJobId').val());
        var carNumber = $('#userCarNumber').val().trim();
        var carType = $('#userCarType').val().trim();
        var imageFile = $('#userImage')[0] && $('#userImage')[0].files && $('#userImage')[0].files[0] ? $('#userImage')[0].files[0] : null;
        
        if (!name || !phone || !password || !jobId) {
            $('#addUserError').text(getTranslation('please_fill_all_fields') || 'Please fill all required fields').show();
            return;
        }

        if (isDriverBySection && (!carNumber || !carType)) {
            $('#addUserError').text(getTranslation('please_fill_all_fields') || 'Please fill all required fields').show();
            return;
        }
        
        // Prepare form data
        var formData = new FormData();
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('password', password);
        formData.append('job_id', jobId);
        if (isDriverBySection) {
            formData.append('user_type_id', DRIVER_USER_TYPE_ID);
        }
        formData.append('car_number', isDriverBySection ? carNumber : '');
        formData.append('car_type', isDriverBySection ? carType : '');
        if (imageFile) {
            formData.append('image', imageFile);
        }
        
        // Submit
        $.ajax({
            url: API_BASE + 'users_insert_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#addUserModal').hide();
                    // Ensure newly created records are visible immediately in the proper list.
                    if (isDriverBySection) {
                        if (listMode !== 'drivers') {
                            setListMode('drivers');
                        } else {
                            listFilterJobId = null;
                            refreshListJobChips();
                            fetchUsers();
                        }
                    } else {
                        if (listMode !== 'users') {
                            setListMode('users');
                        } else {
                            listFilterJobId = null;
                            refreshListJobChips();
                            fetchUsers();
                        }
                    }
                    // Fallback refresh to avoid any race with async table/jobs updates.
                    setTimeout(function() {
                        if (usersTable) {
                            fetchUsers();
                        }
                    }, 350);
                    showToast(getTranslatedText('user_added_successfully', 'User added successfully'), 'success');
                } else if (response.status === 'exists') {
                    $('#addUserError').text(response.message || getTranslation('phone_already_registered') || 'Phone number already registered').show();
                } else {
                    $('#addUserError').text(response.message || getTranslation('error_occurred') || 'An error occurred').show();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error adding user:', error);
                var errorMsg = getTranslation('error_adding_user') || 'Error adding user. Please try again.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                } catch(e) {
                    // Use default error message
                }
                $('#addUserError').text(errorMsg).show();
            }
        });
    }
    
    // Open edit user modal
    function openEditUserModal(userId) {
        // Find user data
        var userData = null;
        if (usersTable) {
            var allData = usersTable.rows().data().toArray();
            userData = allData.find(function(u) {
                return u.id == userId;
            });
        }
        
        if (!userData) {
            showToast(getTranslatedText('user_not_found', 'User not found'), 'error');
            return;
        }
        
        // Populate form
        $('#editUserId').val(userData.id);
        $('#editUserName').val(userData.name);
        $('#editUserPhone').val(userData.phone);
        $('#editUserPassword').val('');
        $('#editUserJobId').val(userData.job_id);
        $('#editCurrentUserTypeId').val(userData.user_type_id || 2);
        $('#editUserCarNumber').val(userData.car_number || '');
        $('#editUserCarType').val(userData.car_type || '');
        $('#editUserIsActive').prop('checked', userData.is_active == 1);
        $('#editUserImage').val('');
        $('#editUserError').hide();
        var imageBase = '<?php echo IMG; ?>';
        var defaultImage = imageBase + 'user.png';
        var currentImage = userData.image ? (imageBase + userData.image) : defaultImage;
        $('#editUserImagePreview').attr('src', currentImage);
        
        // Update translations
        updateEditUserModalTranslations();
        
        // Update status text
        updateEditUserStatusText();
        
        // Fetch jobs if not already loaded
        if (jobsList.length === 0) {
            fetchJobs().then(function() {
                populateEditUserJobSelect(userData);
                toggleDriverFields('edit');
            });
        } else {
            populateEditUserJobSelect(userData);
            toggleDriverFields('edit');
        }
        
        // Show modal
        $('#editUserModal').show();
    }
    
    // Update edit modal translations
    function updateEditUserModalTranslations() {
        var editUserText = getTranslation('edit_user') || 'Edit User';
        $('#editUserModalTitle').text(editUserText);
        
        var nameLabel = getTranslation('name') || 'Name';
        var phoneLabel = getTranslation('phone_number') || 'Phone Number';
        var passwordLabel = getTranslation('password') || 'Password';
        var sectionLabel = getTranslation('section') || 'Section';
        var statusLabel = getTranslation('status') || 'Status';
        var optionalText = getTranslation('optional') || 'Optional';
        var isArabicUi = getCurrentLang() === 'ar';
        var carNumberLabel = getTranslation('car_number');
        if (!carNumberLabel || carNumberLabel === 'car_number' || (isArabicUi && carNumberLabel === 'Car Number')) {
            carNumberLabel = isArabicUi ? 'رقم السيارة' : 'Car Number';
        }
        var carTypeLabel = getTranslation('car_type');
        if (!carTypeLabel || carTypeLabel === 'car_type' || (isArabicUi && carTypeLabel === 'Car Type')) {
            carTypeLabel = isArabicUi ? 'نوع السيارة' : 'Car Type';
        }
        var imageLabel = getCurrentLang() === 'ar' ? 'الصورة الشخصية الحالية / تغيير الصورة (اختياري)' : 'Current Profile Image / Replace Image (Optional)';
        
        $('#editUserModal label[data-translate="name"]').text(nameLabel);
        $('#editUserModal label[data-translate="phone_number"]').text(phoneLabel);
        // Update password label with optional text
        var $passwordLabel = $('#editUserModal label[data-translate="password"]');
        if ($passwordLabel.length) {
            $passwordLabel.html(passwordLabel + ' <small style="color: #999;">(' + optionalText + ')</small>');
        }
        $('#editUserModal label[data-translate="section"]').text(sectionLabel);
        $('#editUserModal label[data-translate="status"]').text(statusLabel);
        $('#editUserCarNumberLabel').text(carNumberLabel);
        $('#editUserCarTypeLabel').text(carTypeLabel);
        $('#editUserImageLabel').text(imageLabel);
        
        $('#editUserName').attr('placeholder', nameLabel);
        $('#editUserPhone').attr('placeholder', phoneLabel);
        $('#editUserPassword').attr('placeholder', passwordLabel);
        $('#editUserCarNumber').attr('placeholder', carNumberLabel);
        $('#editUserCarType').attr('placeholder', carTypeLabel);
        
        // Update select placeholder
        var $select = $('#editUserJobId');
        var selectSectionText = getTranslation('select_section') || 'Select Section';
        if ($select.find('option:first').length) {
            $select.find('option:first').text(selectSectionText);
        }
        
        $('#cancelEditUserBtn').text(getTranslation('cancel') || 'Cancel');
        $('#submitEditUserBtn').text(getTranslation('update') || 'Update');
        
        // Update status text
        updateEditUserStatusText();
    }
    
    // Update status text based on toggle state
    function updateEditUserStatusText() {
        var isActive = $('#editUserIsActive').is(':checked');
        var statusText = isActive ? (getTranslation('active') || 'Active') : (getTranslation('inactive') || 'Inactive');
        $('#editUserStatusText').text(statusText);
    }
    
    // Submit edit user
    function submitEditUser() {
        var userData = checkUserAccess();
        if (!userData) return;
        
        var userId = $('#editUserId').val();
        var name = $('#editUserName').val().trim();
        var phone = $('#editUserPhone').val().trim();
        var password = $('#editUserPassword').val();
        var jobId = $('#editUserJobId').val();
        var currentUserTypeId = parseInt($('#editCurrentUserTypeId').val(), 10) || 2;
        var isDriverBySection = isDriverJob($('#editUserJobId').val());
        var carNumber = $('#editUserCarNumber').val().trim();
        var carType = $('#editUserCarType').val().trim();
        var isActive = $('#editUserIsActive').is(':checked') ? 1 : 0;
        var editImageFile = $('#editUserImage')[0] && $('#editUserImage')[0].files && $('#editUserImage')[0].files[0] ? $('#editUserImage')[0].files[0] : null;
        
        if (!name || !phone || !jobId) {
            $('#editUserError').text(getTranslation('please_fill_all_fields') || 'Please fill all required fields').show();
            return;
        }

        if (isDriverBySection && (!carNumber || !carType)) {
            $('#editUserError').text(getTranslation('please_fill_all_fields') || 'Please fill all required fields').show();
            return;
        }
        
        var formData = new FormData();
        formData.append('user_id', userId);
        formData.append('name', name);
        formData.append('phone', phone);
        if (password) {
            formData.append('password', password);
        }
        formData.append('job_id', jobId);
        if (isDriverBySection) {
            formData.append('user_type_id', DRIVER_USER_TYPE_ID);
        } else if (currentUserTypeId === DRIVER_USER_TYPE_ID) {
            formData.append('user_type_id', 2);
        } else {
            formData.append('user_type_id', currentUserTypeId);
        }
        formData.append('car_number', isDriverBySection ? carNumber : '');
        formData.append('car_type', isDriverBySection ? carType : '');
        formData.append('is_active', isActive);
        if (editImageFile) {
            formData.append('image', editImageFile);
        }
        
        $.ajax({
            url: API_BASE + 'users_update_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#editUserModal').hide();
                    fetchUsers();
                    // Show toast after a small delay to ensure modal is fully closed
                    setTimeout(function() {
                        showToast(getTranslatedText('user_updated_successfully', 'User updated successfully'), 'success');
                    }, 300);
                } else if (response.status === 'exists') {
                    $('#editUserError').text(response.message || getTranslation('phone_already_registered') || 'Phone number already registered').show();
                } else {
                    $('#editUserError').text(response.message || getTranslation('error_occurred') || 'An error occurred').show();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating user:', error);
                var errorMsg = getTranslation('error_updating_user') || 'Error updating user. Please try again.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                } catch(e) {
                    // Use default error message
                }
                $('#editUserError').text(errorMsg).show();
            }
        });
    }
    
    // Event handlers
    $(document).on('click', '#addUserBtn', function() {
        openAddUserModal();
    });
    
    $(document).on('click', '#closeAddUserModal, #cancelAddUserBtn', function() {
        $('#addUserModal').hide();
    });
    
    $(document).on('click', '#submitAddUserBtn', function() {
        submitAddUser();
    });

    function isDriverJob(jobId) {
        var normalizedJobId = parseInt(jobId, 10);
        if (isNaN(normalizedJobId)) return false;
        return driverJobIds.indexOf(normalizedJobId) !== -1;
    }

    function toggleDriverFields(mode) {
        var isEdit = mode === 'edit';
        var sectionSelector = isEdit ? '#editUserJobId' : '#userJobId';
        var carNumberContainer = isEdit ? '#editCarNumberContainer' : '#addCarNumberContainer';
        var carTypeContainer = isEdit ? '#editCarTypeContainer' : '#addCarTypeContainer';
        var carNumberInput = isEdit ? '#editUserCarNumber' : '#userCarNumber';
        var carTypeInput = isEdit ? '#editUserCarType' : '#userCarType';
        var isDriver = isDriverJob($(sectionSelector).val());

        $(carNumberContainer).toggle(isDriver);
        $(carTypeContainer).toggle(isDriver);
        $(carNumberInput).prop('required', isDriver);
        $(carTypeInput).prop('required', isDriver);

        if (!isDriver) {
            $(carNumberInput).val('');
            $(carTypeInput).val('');
        }
    }

    $(document).on('change', '#userJobId', function() {
        toggleDriverFields('add');
    });

    $(document).on('change', '#editUserJobId', function() {
        toggleDriverFields('edit');
    });

    $(document).on('change', '#editUserImage', function() {
        var file = this.files && this.files[0] ? this.files[0] : null;
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#editUserImagePreview').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '#listModeUsersBtn', function() {
        setListMode('users');
    });

    $(document).on('click', '#listModeDriversBtn', function() {
        setListMode('drivers');
    });

    $(document).on('click', '.job-filter-chip', function() {
        var raw = $(this).attr('data-list-filter-job');
        if (raw === '' || raw === undefined) {
            listFilterJobId = null;
        } else {
            listFilterJobId = parseInt(raw, 10);
            if (isNaN(listFilterJobId)) {
                listFilterJobId = null;
            }
        }
        refreshListJobChips();
        if (usersTable) {
            fetchUsers();
        } else {
            loadUsersThenInitTable();
        }
    });
    
    // Edit user handlers
    $(document).on('click', '.btn-edit', function() {
        var userId = $(this).data('user-id');
        openEditUserModal(userId);
    });
    
    $(document).on('click', '#closeEditUserModal, #cancelEditUserBtn', function() {
        $('#editUserModal').hide();
    });
    
    $(document).on('click', '#submitEditUserBtn', function() {
        submitEditUser();
    });
    
    // Toggle switch handler in edit modal
    $(document).on('change', '#editUserIsActive', function() {
        updateEditUserStatusText();
    });
    
    // Convert user type handlers
    var userTypesList = [];
    
    // Fetch user types
    function fetchUserTypes() {
        return $.ajax({
            url: API_BASE + 'user_types_fetch_api.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    userTypesList = response.data;
                }
            },
            error: function() {
                console.error('Error fetching user types');
            }
        });
    }
    
    // Update convert user type modal translations
    function updateConvertUserTypeModalTranslations() {
        const currentLang = getCurrentLang();
        const t = {
            'en': {
                'convert_user_type': 'Convert User Type',
                'convert_user_type_for': 'Convert user type for',
                'current_type': 'Current Type',
                'new_user_type': 'New User Type',
                'select_user_type': 'Select User Type',
                'select_category': 'Select Category',
                'convert': 'Convert',
                'cancel': 'Cancel',
                'converting': 'Converting...'
            },
            'ar': {
                'convert_user_type': 'تحويل نوع المستخدم',
                'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                'current_type': 'النوع الحالي',
                'new_user_type': 'نوع المستخدم الجديد',
                'select_user_type': 'اختر نوع المستخدم',
                'select_category': 'اختر الفئة',
                'convert': 'تحويل',
                'cancel': 'إلغاء',
                'converting': 'جاري التحويل...'
            }
        };
        const translations = t[currentLang] || t['en'];
        
        // Update modal title
        $('#convertUserTypeModalTitle').text(translations.convert_user_type);
        
        // Update label
        $('#convertUserTypeModal label[data-translate="new_user_type"]').text(translations.new_user_type);
        
        // Update category label
        $('#convertUserTypeModal label[data-translate="select_category"]').text(translations.select_category);
        
        // Update select placeholder for user type
        const $select = $('#convertNewTypeId');
        const firstOption = $select.find('option:first');
        if (firstOption.length && firstOption.val() === '') {
            firstOption.text(translations.select_user_type);
        }
        
        // Update select placeholder for category
        const $categorySelect = $('#convertJobId');
        const categoryFirstOption = $categorySelect.find('option:first');
        if (categoryFirstOption.length && categoryFirstOption.val() === '') {
            categoryFirstOption.text(translations.select_category);
        }
        
        // Update buttons
        $('#submitConvertUserTypeBtn').text(translations.convert);
        $('#cancelConvertUserTypeBtn').text(translations.cancel);
    }
    
    // Open convert user type modal
    function openConvertUserTypeModal(userId, currentTypeId, currentTypeName, userName) {
        // Update modal translations first
        updateConvertUserTypeModalTranslations();
        
        $('#convertUserId').val(userId);
        $('#convertCurrentTypeId').val(currentTypeId);
        $('#convertUserTypeError').hide();
        
        // Update info text with proper translations
        const currentLang = getCurrentLang();
        const t = {
            'en': {
                'convert_user_type_for': 'Convert user type for',
                'current_type': 'Current Type'
            },
            'ar': {
                'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                'current_type': 'النوع الحالي'
            }
        };
        const translations = t[currentLang] || t['en'];
        
        const infoText = translations.convert_user_type_for + ': <strong>' + userName + '</strong><br>';
        const currentTypeText = translations.current_type;
        $('#convertUserInfo').html(infoText + currentTypeText + ': <strong>' + (currentTypeName || '-') + '</strong>');
        
        // Load user types and populate dropdown
        fetchUserTypes().then(function() {
            var $select = $('#convertNewTypeId');
            // Keep the first option (placeholder) and add new options
            const placeholderText = getTranslation('select_user_type') || 'Select User Type';
            $select.find('option:not(:first)').remove();
            
            userTypesList.forEach(function(type) {
                // Exclude admin (id = 1) and current type
                if (type.id != 1 && type.id != currentTypeId) {
                    $select.append('<option value="' + type.id + '">' + type.type_name + '</option>');
                }
            });
            
            // Load jobs for job_id selection
            fetchJobsForConvert();
        });
        
        // Add change event listener to show/hide category field
        $('#convertNewTypeId').off('change').on('change', function() {
            const newTypeId = $(this).val();
            if (newTypeId == 2) {
                // Show category field when converting to employee (type 2)
                $('#convertCategoryContainer').show();
            } else {
                // Hide category field for other types
                $('#convertCategoryContainer').hide();
                $('#convertJobId').val('');
            }
        });
        
        $('#convertUserTypeModal').show();
    }
    
    // Submit convert user type
    function submitConvertUserType() {
        var userId = $('#convertUserId').val();
        var newTypeId = $('#convertNewTypeId').val();
        var jobId = $('#convertJobId').val();
        var userData = checkUserAccess();
        const currentLang = getCurrentLang();
        
        if (!userData) return;
        
        if (!userId || !newTypeId) {
            $('#convertUserTypeError').text(getTranslation('please_select_user_type') || 'Please select a user type').show();
            return;
        }
        
        // If converting to employee (type 2), job_id is required
        if (newTypeId == 2 && !jobId) {
            const errorMsg = getTranslation('please_select_category_employee') || (currentLang === 'ar' ? 'يرجى اختيار الفئة للمستخدم' : 'Please select a category for the employee');
            $('#convertUserTypeError').text(errorMsg).show();
            return;
        }
        
        var formData = new FormData();
        formData.append('current_user_id', userData.id);
        formData.append('user_id', userId);
        formData.append('user_type_id', newTypeId);
        
        // Add job_id if converting to employee (type 2)
        if (newTypeId == 2 && jobId) {
            formData.append('job_id', jobId);
        }
        
        var convertingText = getTranslatedText('converting', 'Converting...');
        if (convertingText === 'converting' || convertingText.indexOf('_') !== -1) {
            convertingText = currentLang === 'ar' ? 'جاري التحويل...' : 'Converting...';
        }
        $('#submitConvertUserTypeBtn').prop('disabled', true).text(convertingText);
        
        $.ajax({
            url: API_BASE + 'user_type_update_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#convertUserTypeModal').hide();
                    // Use getTranslatedText with fallback to ensure proper translation
                    var successMsg = getTranslatedText('user_type_updated_successfully', 'User type updated successfully');
                    // If translation returns the key itself (with underscore), use fallback
                    if (successMsg === 'user_type_updated_successfully' || successMsg.indexOf('_') !== -1) {
                        successMsg = currentLang === 'ar' ? 'تم تحديث نوع المستخدم بنجاح' : 'User type updated successfully';
                    }
                    showToast(successMsg, 'success');
                    fetchUsers(); // Refresh table
                } else {
                    $('#convertUserTypeError').text(response.message || getTranslation('error_occurred')).show();
                    var convertText = getTranslatedText('convert', 'Convert');
                    if (convertText === 'convert' || convertText.indexOf('_') !== -1) {
                        convertText = currentLang === 'ar' ? 'تحويل' : 'Convert';
                    }
                    $('#submitConvertUserTypeBtn').prop('disabled', false).text(convertText);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error converting user type:', error);
                var errorMsg = getTranslation('error_converting_user_type') || 'Error converting user type. Please try again.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                } catch(e) {
                    // Use default error message
                }
                $('#convertUserTypeError').text(errorMsg).show();
                var convertText = getTranslatedText('convert', 'Convert');
                if (convertText === 'convert' || convertText.indexOf('_') !== -1) {
                    convertText = currentLang === 'ar' ? 'تحويل' : 'Convert';
                }
                $('#submitConvertUserTypeBtn').prop('disabled', false).text(convertText);
            }
        });
    }
    
    // Event handlers for convert user type
    $(document).on('click', '.btn-convert', function() {
        var userId = $(this).data('user-id');
        var currentTypeId = $(this).data('current-type-id');
        var currentTypeName = $(this).data('current-type-name');
        var userName = usersTable.row($(this).closest('tr')).data().name;
        openConvertUserTypeModal(userId, currentTypeId, currentTypeName, userName);
    });
    
    $(document).on('click', '#closeConvertUserTypeModal, #cancelConvertUserTypeBtn', function() {
        $('#convertUserTypeModal').hide();
        // Reset form
        $('#convertNewTypeId').val('');
        $('#convertJobId').val('');
        $('#convertCategoryContainer').hide();
        $('#convertUserTypeError').hide();
    });
    
    $(document).on('click', '#submitConvertUserTypeBtn', function() {
        submitConvertUserType();
    });
    
    // Store original updateTranslations function (only once)
    var originalUpdateTranslationsStored = false;
    
    // Password toggle functionality
    function initPasswordToggles() {
        // Toggle password visibility for add user modal
        $(document).on('click', '#toggleUserPassword', function() {
            var passwordInput = $('#userPassword');
            var icon = $(this);
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
        
        // Toggle password visibility for edit user modal
        $(document).on('click', '#toggleEditUserPassword', function() {
            var passwordInput = $('#editUserPassword');
            var icon = $(this);
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    }
    
    // Initialize on page load
    $(document).ready(function() {
        initPasswordToggles();
        if (checkUserAccess()) {
            // Ensure list-mode filters are translated immediately on first paint
            updateUsersFilterTranslations();
            // Set up translation override only once
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function' && !originalUpdateTranslationsStored) {
                // Store the original function
                var originalUpdateTranslations = window.TranslationSystem.updateTranslations.bind(window.TranslationSystem);
                originalUpdateTranslationsStored = true;
                
                // Override updateTranslations to refresh modal translations on language change
                window.TranslationSystem.updateTranslations = function(lang) {
                    // Call original function first
                    originalUpdateTranslations(lang);
                    
                    // Update modal translations
                    updateUserModalTranslations();
                    updateEditUserModalTranslations();
                    updateConvertUserTypeModalTranslations();
                    updateUsersFilterTranslations();
                    
                    // If convert modal is open, update the user info text
                    if ($('#convertUserTypeModal').is(':visible')) {
                        const userId = $('#convertUserId').val();
                        const currentTypeId = $('#convertCurrentTypeId').val();
                        if (userId && usersTable) {
                            const allData = usersTable.rows().data().toArray();
                            const userData = allData.find(function(u) {
                                return u.id == userId;
                            });
                            if (userData) {
                                const currentTypeName = userData.user_type_name || '';
                                const userName = userData.name || '';
                                const currentLang = getCurrentLang();
                                const t = {
                                    'en': {
                                        'convert_user_type_for': 'Convert user type for',
                                        'current_type': 'Current Type'
                                    },
                                    'ar': {
                                        'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                                        'current_type': 'النوع الحالي'
                                    }
                                };
                                const translations = t[currentLang] || t['en'];
                                const infoText = translations.convert_user_type_for + ': <strong>' + userName + '</strong><br>';
                                const currentTypeText = translations.current_type;
                                $('#convertUserInfo').html(infoText + currentTypeText + ': <strong>' + (currentTypeName || '-') + '</strong>');
                            }
                        }
                    }
                    
                    // Update DataTable column headers
                    if (usersTable) {
                        try {
                            if (usersTable.column(0).header()) {
                                usersTable.column(0).header().textContent = getTranslation('name');
                            }
                            if (usersTable.column(1).header()) {
                                usersTable.column(1).header().textContent = getTranslation('phone_number');
                            }
                            if (usersTable.column(2).header()) {
                                usersTable.column(2).header().textContent = getTranslation('section');
                            }
                            if (usersTable.column(3).header()) {
                                usersTable.column(3).header().textContent = getTranslation('status');
                            }
                            if (usersTable.column(4).header()) {
                                usersTable.column(4).header().textContent = getTranslation('actions') || 'Actions';
                            }
                            // Redraw table to update edit button texts and other dynamic content
                            usersTable.draw(false);
                        } catch(e) {
                            console.error('Error updating DataTable headers:', e);
                        }
                    }
                    
                    // Update DataTable language
                    if (usersTable) {
                        var currentLang = getCurrentLang();
                        var languageConfig = {
                            'en': {
                                'emptyTable': 'No data available in table',
                                'info': 'Showing _START_ to _END_ of _TOTAL_ entries',
                                'infoEmpty': 'Showing 0 to 0 of 0 entries',
                                'infoFiltered': '(filtered from _MAX_ total entries)',
                                'lengthMenu': 'Show _MENU_ entries',
                                'search': 'Search:',
                                'zeroRecords': 'No matching records found',
                                'paginate': {
                                    'first': 'First',
                                    'last': 'Last',
                                    'next': 'Next',
                                    'previous': 'Previous'
                                }
                            },
                            'ar': {
                                'emptyTable': 'لا توجد بيانات متاحة في الجدول',
                                'info': 'عرض _START_ إلى _END_ من _TOTAL_ إدخال',
                                'infoEmpty': 'عرض 0 إلى 0 من 0 إدخال',
                                'infoFiltered': '(منتقاة من _MAX_ إدخال)',
                                'lengthMenu': 'عرض _MENU_ إدخال',
                                'search': 'بحث:',
                                'zeroRecords': 'لا توجد سجلات مطابقة',
                                'paginate': {
                                    'first': 'الأول',
                                    'last': 'الأخير',
                                    'next': 'التالي',
                                    'previous': 'السابق'
                                }
                            }
                        };
                        usersTable.settings()[0].oLanguage = languageConfig[currentLang] || languageConfig['en'];
                        usersTable.draw();
                    }
                };
            }
            
            // Apply translations
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                window.TranslationSystem.updateTranslations();
            }
            
            loadUsersThenInitTable();
            
            // Update modal translations on initial load (after a delay to ensure TranslationSystem is ready)
            setTimeout(function() {
                updateUserModalTranslations();
                updateEditUserModalTranslations();
                updateUsersFilterTranslations();
            }, 500);
        }
    });
    
})(jQuery);
</script>

