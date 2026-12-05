@extends('Layout.Fizadashboard')

@section('title', 'Create Role - Apexbooks')
@section('page-name', 'User Management')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/create-role.css') }}">
@endsection

@section('content')

<div class="cr-page-wrapper">
    
    <!-- Header -->
    <div class="cr-top-header">
        <div>
            <div class="cr-breadcrumb">Dashboard &gt; Roles &gt; Create Role</div>
            <h1 class="cr-title">Create New Role</h1>
            <p class="cr-subtitle">Define role details and select module permissions to control user access.</p>
        </div>
        <a href="#" onclick="window.history.back(); return false;" class="cr-btn-outline">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- 1. Role Details Card -->
    <div class="cr-card">
        <div class="cr-card-header">
            <div class="cr-card-header-left">
                <div class="cr-icon-box">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="cr-card-title">Role Details</h3>
                    <p class="cr-card-subtitle">Specify the identifier and display title for this role.</p>
                </div>
            </div>
            <div class="cr-permissions-badge" id="topPermissionsBadge">
                <i class="fa-solid fa-key"></i> <span id="topSelectedCount">0</span> Permissions Selected
            </div>
        </div>

        <div class="cr-form-grid">
            <div class="cr-form-group">
                <label class="cr-label">Name <span>*</span></label>
                <input type="text" class="cr-input" placeholder="e.g., manager, finance-specialist" required>
                <small class="cr-help-text">Unique system identifier used for permissions.</small>
            </div>
            <div class="cr-form-group">
                <label class="cr-label">Label <span>*</span></label>
                <input type="text" class="cr-input" placeholder="e.g., Manager, Finance Specialist" required>
                <small class="cr-help-text">Human-readable display name for the role.</small>
            </div>
        </div>
    </div>

    <!-- 2. Module Permissions Card -->
    <div class="cr-card">
        <div class="cr-card-header" style="border-bottom: none; padding-bottom: 0; margin-bottom: 20px;">
            <div class="cr-card-header-left">
                <div class="cr-icon-box">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <h3 class="cr-card-title">Module Permissions</h3>
                    <p class="cr-card-subtitle">Grant or revoke specific access rights across features.</p>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="cr-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="moduleSearch" placeholder="Search modules or permissions...">
        </div>

        <!-- Tabs -->
        <div class="cr-tabs">
            <button class="cr-tab active" data-target="general">General</button>
            <button class="cr-tab" data-target="product">Product & Service</button>
            <button class="cr-tab" data-target="accounting">Accounting</button>
            <button class="cr-tab" data-target="cms">CMS</button>
            <button class="cr-tab" data-target="retainer">Retainer</button>
            <button class="cr-tab" data-target="double-entry">Double Entry</button>
            <button class="cr-tab" data-target="financial-goal">Financial Goal</button>
            <button class="cr-tab" data-target="budget-planner">Budget Planner</button>
            <button class="cr-tab" data-target="contract">Contract</button>
        </div>

        <!-- Permissions Container -->
        <div class="cr-permissions-container" id="permissionsContainer">
            
            <!-- General Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllGeneral">
                        <label for="selectAllGeneral" class="cr-module-name">Dashboard</label>
                    </div>
                    <div class="cr-module-count" id="countGeneral">0 / 1 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item">
                        <input type="checkbox" class="cr-checkbox permission-checkbox" data-group="general">
                        <span>Manage Dashboard</span>
                    </label>
                </div>
            </div>

            <!-- Users Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllUsers">
                        <label for="selectAllUsers" class="cr-module-name">Users</label>
                    </div>
                    <div class="cr-module-count" id="countUsers">0 / 10 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Manage Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Manage All Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Manage Own Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Create Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Edit Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Delete Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Change Password Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Login As User</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>Change Status Users</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="users"><span>View Login History</span></label>
                </div>
            </div>

            <!-- Roles Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllRoles">
                        <label for="selectAllRoles" class="cr-module-name">Roles</label>
                    </div>
                    <div class="cr-module-count" id="countRoles">0 / 4 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="roles"><span>Manage Roles</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="roles"><span>Create Roles</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="roles"><span>Edit Roles</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="roles"><span>Delete Roles</span></label>
                </div>
            </div>

            <!-- Warehouses Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllWarehouses">
                        <label for="selectAllWarehouses" class="cr-module-name">Warehouses</label>
                    </div>
                    <div class="cr-module-count" id="countWarehouses">0 / 6 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Manage Warehouses</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Manage All Warehouses</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Manage Own Warehouses</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Create Warehouses</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Edit Warehouses</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="warehouses"><span>Delete Warehouses</span></label>
                </div>
            </div>

            <!-- Settings Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllSettings">
                        <label for="selectAllSettings" class="cr-module-name">Settings</label>
                    </div>
                    <div class="cr-module-count" id="countSettings">0 / 24 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Manage Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Edit Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Manage Brand Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Edit Brand Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Manage Company Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Edit Company Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Manage System Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Edit System Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Manage Currency Settings</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="settings"><span>Edit Currency Settings</span></label>
                </div>
            </div>

            <!-- Sales Invoices Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllSalesInv">
                        <label for="selectAllSalesInv" class="cr-module-name">Sales Invoices</label>
                    </div>
                    <div class="cr-module-count" id="countSalesInv">0 / 9 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Manage Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Manage All Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Manage Own Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>View Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Create Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Edit Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Delete Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Post Sales Invoices</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesinv"><span>Print Sales Invoices</span></label>
                </div>
            </div>

            <!-- Sales Proposals Module Group -->
            <div class="cr-module-group" data-module="general">
                <div class="cr-module-header">
                    <div class="cr-checkbox-wrap">
                        <input type="checkbox" class="cr-checkbox module-select-all" id="selectAllSalesProp">
                        <label for="selectAllSalesProp" class="cr-module-name">Sales Proposals</label>
                    </div>
                    <div class="cr-module-count" id="countSalesProp">0 / 12 Selected</div>
                </div>
                <div class="cr-permission-grid">
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Manage Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Manage All Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Manage Own Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>View Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Create Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Edit Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Delete Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Print Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Sent Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Accept Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Convert Sales Proposals</span></label>
                    <label class="cr-permission-item"><input type="checkbox" class="cr-checkbox permission-checkbox" data-group="salesprop"><span>Reject Sales Proposals</span></label>
                </div>
            </div>

        </div>

    </div>

    <!-- Footer Actions -->
    <div class="cr-footer-actions">
        <a href="#" onclick="window.history.back(); return false;" class="cr-btn-cancel">Cancel</a>
        <button type="button" class="cr-btn-create" onclick="submitForm()">Create Role</button>
    </div>

</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/create-role.js') }}"></script>
@endsection