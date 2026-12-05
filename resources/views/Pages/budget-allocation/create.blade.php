@extends('Layout.Fizadashboard') <!-- Apne layout ka naam check kar lein -->

@section('title', 'Create Budget Allocation')
@section('page-name', 'Budget Allocation')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/budget-allocation.css') }}">
@endsection

@section('content')

<div class="ba-page-wrapper">
    <div class="ba-form-card">
        
        <!-- Header -->
        <div class="ba-form-header">
            <h2>Create Budget Allocation</h2>
            <a href="{{ url()->previous() }}" class="ba-close-btn">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>

        <!-- Form -->
        <form id="budgetAllocationForm">
            @csrf

            <!-- Budget Dropdown -->
            <div class="ba-form-group">
                <label>Budget <span class="text-danger">*</span></label>
                <div class="ba-custom-select" id="budgetDropdown">
                    <div class="ba-select-trigger">
                        <span class="ba-selected-text" style="color: #64748b;">Select Budget</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="ba-select-menu">
                        <div class="ba-select-option" data-value="Q1 Marketing">Q1 Marketing</div>
                        <div class="ba-select-option" data-value="Q2 IT Operations">Q2 IT Operations</div>
                        <div class="ba-select-option" data-value="Annual Sales Budget">Annual Sales Budget</div>
                    </div>
                </div>
                <!-- Hidden input for backend submission -->
                <input type="hidden" name="budget_id" id="budgetValue" required>
            </div>

            <!-- Account Dropdown -->
            <div class="ba-form-group">
                <label>Account <span class="text-danger">*</span></label>
                <div class="ba-custom-select" id="accountDropdown">
                    <div class="ba-select-trigger">
                        <span class="ba-selected-text" style="color: #64748b;">Select Account</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="ba-select-menu">
                        <div class="ba-select-option" data-value="Advertising Expense">Advertising Expense</div>
                        <div class="ba-select-option" data-value="Software Licenses">Software Licenses</div>
                        <div class="ba-select-option" data-value="Office Supplies">Office Supplies</div>
                    </div>
                </div>
                <!-- Hidden input for backend submission -->
                <input type="hidden" name="account_id" id="accountValue" required>
            </div>

            <!-- Allocated Amount -->
            <div class="ba-form-group">
                <label>Allocated Amount <span class="text-danger">*</span></label>
                <div class="ba-input-wrapper">
                    <span class="ba-currency-symbol">$</span>
                    <input type="number" step="0.01" name="allocated_amount" class="ba-input" placeholder="0.00" required>
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="ba-form-footer">
                <a href="{{ url()->previous() }}" class="ba-btn-cancel">Cancel</a>
                <button type="submit" class="ba-btn-create">Create</button>
            </div>

        </form>
        
    </div>
</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/budget-allocation.js') }}"></script>
@endsection