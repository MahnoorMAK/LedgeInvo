@extends('Layout.Fizadashboard')

@section('title', 'Create Warehouse')
@section('page-name', 'Warehouses')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/warehouse.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<div class="wh-page-wrapper">
    <div class="wh-modal-card">
        
        <!-- Header -->
        <div class="wh-modal-header">
            <h2>Create Warehouse</h2>
            <button class="wh-close-btn" onclick="window.history.back()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Form -->
        <form id="warehouseForm">
            @csrf

            <!-- Name & Icon Row -->
            <div class="wh-form-group wh-name-row">
                <label>Name <span class="text-danger">*</span></label>
                <div class="wh-flex-row">
                    <input type="text" id="whName" class="wh-input" placeholder="Enter warehouse name" required>
                    <button type="button" class="wh-icon-btn" title="Generate Icon">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </button>
                </div>
            </div>

            <!-- Address -->
            <div class="wh-form-group">
                <label>Address <span class="text-danger">*</span></label>
                <input type="text" id="whAddress" class="wh-input" placeholder="Enter full address" required>
            </div>

            <!-- City & Zip Code Row -->
            <div class="wh-row">
                <div class="wh-form-group wh-col">
                    <label>City <span class="text-danger">*</span></label>
                    <input type="text" id="whCity" class="wh-input" placeholder="Enter city" required>
                </div>
                <div class="wh-form-group wh-col">
                    <label>Zip Code <span class="text-danger">*</span></label>
                    <input type="text" id="whZip" class="wh-input" placeholder="Enter zip code" required>
                </div>
            </div>

            <!-- Phone & Email Row -->
            <div class="wh-row">
                <div class="wh-form-group wh-col">
                    <label>Phone</label>
                    <input type="text" id="whPhone" class="wh-input" placeholder="Enter phone number">
                    <small class="wh-help-text">Format: +[country code][phone number]</small>
                </div>
                <div class="wh-form-group wh-col">
                    <label>Email</label>
                    <input type="email" id="whEmail" class="wh-input" placeholder="Enter email address">
                </div>
            </div>

            <!-- Status -->
            <div class="wh-form-group">
                <label>Status</label>
                <select id="whStatus" class="wh-input">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <!-- Footer -->
            <div class="wh-modal-footer">
                <button type="button" class="wh-btn-cancel" onclick="window.history.back()">Cancel</button>
                <button type="submit" class="wh-btn-create">Create</button>
            </div>

        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/warehouse.js') }}"></script>
    
@endsection