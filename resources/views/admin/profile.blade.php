@extends('layouts.admin')

@section('title', 'Admin Profile')

@section('content')
@php
    $adminUser = \Illuminate\Support\Facades\Auth::user();
    $photoUrl = $adminUser->profilePhotoUrl();
    $initials = $adminUser->initials();
@endphp

<link rel="stylesheet" href="{{ asset('css/admin-finance.css') }}?v={{ filemtime(public_path('css/admin-finance.css')) }}">

<style>
    .profile-page-wrap {
        max-width: 780px;
        margin: 0 auto;
        width: 100%;
    }

    .profile-header {
        margin-bottom: 24px;
    }

    .profile-header h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.2;
    }

    .profile-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .profile-card {
        padding: 28px 32px;
        margin-bottom: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    .profile-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 20px 0;
    }

    .photo-card-body {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .avatar-upload-wrap {
        position: relative;
        width: 96px;
        height: 96px;
        border-radius: 50%;
        background: var(--primary, #1a2e4a);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        overflow: hidden;
        flex-shrink: 0;
        cursor: pointer;
        border: 3px solid #e2e8f0;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        transition: border-color 0.18s ease, transform 0.18s ease;
    }

    .avatar-upload-wrap:hover {
        border-color: #3b82f6;
        transform: scale(1.02);
    }

    .avatar-upload-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .avatar-upload-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        font-size: 11px;
        font-weight: 700;
        opacity: 0;
        transition: opacity 0.18s ease;
    }

    .avatar-upload-wrap:hover .avatar-upload-overlay {
        opacity: 1;
    }

    .photo-meta {
        flex: 1;
        min-width: 220px;
    }

    .photo-meta-name {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 4px 0;
    }

    .photo-meta-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 14px 0;
    }

    .photo-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-photo-upload {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 10px;
        background: var(--primary, #1a2e4a);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: opacity 0.15s ease, transform 0.15s ease;
    }

    .btn-photo-upload:hover {
        opacity: 0.92;
    }

    .btn-photo-upload:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-photo-remove {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 10px;
        background: #ffffff;
        color: #dc2626;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #fecaca;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-photo-remove:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .photo-hint {
        margin-top: 10px;
        font-size: 12px;
        color: #94a3b8;
    }

    .photo-error {
        display: none;
        margin-top: 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: #dc2626;
    }

    .profile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 20px;
    }

    .profile-col-full {
        grid-column: 1 / -1;
    }

    .profile-field {
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .profile-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 8px;
    }

    .profile-input {
        width: 100%;
        box-sizing: border-box;
        min-width: 0;
        padding: 11px 14px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .profile-input:focus {
        outline: none;
        border-color: var(--primary, #1a2e4a);
        box-shadow: 0 0 0 3px rgba(26, 46, 74, 0.12);
    }

    .profile-input[readonly] {
        background-color: #f1f5f9;
        color: #334155;
        cursor: not-allowed;
    }

    .profile-input.is-invalid {
        border-color: #dc2626 !important;
        background-color: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
    }

    .pw-input-wrap {
        position: relative;
        width: 100%;
    }

    .pw-input-wrap .profile-input {
        padding-right: 44px;
    }

    .pw-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        padding: 6px;
        cursor: pointer;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }

    .pw-toggle-btn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }

    .field-error {
        display: none;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #dc2626;
        line-height: 1.4;
    }

    .field-error.visible {
        display: flex;
    }

    .pw-form-stack {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .pw-general-error {
        display: none;
        padding: 10px 14px;
        border-radius: 10px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        font-size: 13px;
        font-weight: 600;
    }

    .pw-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-top: 4px;
    }

    .pw-submit-btn {
        padding: 11px 24px;
        font-weight: 700;
        background: var(--primary, #1a2e4a);
        border-color: var(--primary, #1a2e4a);
        border-radius: 10px;
    }

    @media (max-width: 640px) {
        .profile-header h1 {
            font-size: 22px;
        }

        .profile-card {
            padding: 20px 18px;
            margin-bottom: 16px;
        }

        .photo-card-body {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .profile-col-full {
            grid-column: auto;
        }

        .pw-actions {
            justify-content: stretch;
        }

        .pw-submit-btn {
            width: 100%;
            justify-content: center;
            padding: 12px 20px;
        }
    }
</style>

<div class="fade-in profile-page-wrap">
    <div class="profile-header">
        <h1>Admin Profile</h1>
        <p>Manage your profile photo, account details, and portal security.</p>
    </div>

    <!-- Profile Photo -->
    <div class="analytic-card profile-card">
        <h3 class="profile-card-title">Profile Photo</h3>
        <div class="photo-card-body">
            <div class="avatar-upload-wrap" id="adminProfileAvatarPreview" onclick="document.getElementById('adminPhotoInput').click()" title="Click to change profile photo">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $adminUser->name }}">
                @else
                    <span>{{ $initials }}</span>
                @endif
                <div class="avatar-upload-overlay">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Change</span>
                </div>
            </div>

            <div class="photo-meta">
                <div class="photo-meta-name" id="photoMetaName">{{ $adminUser->name }}</div>
                <div class="photo-meta-sub" id="photoMetaSub">{{ $adminUser->email }} &middot; Administrator</div>
                <div class="photo-actions">
                    <input type="file" id="adminPhotoInput" accept="image/png,image/jpeg,image/webp" style="display: none;" onchange="uploadAdminPhoto(this)">
                    <button type="button" id="btnChangePhoto" class="btn-photo-upload" onclick="document.getElementById('adminPhotoInput').click()">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span>Change Photo</span>
                    </button>
                    <button type="button" id="btnRemovePhoto" class="btn-photo-remove" onclick="removeAdminPhoto()" style="display: {{ $photoUrl ? 'inline-flex' : 'none' }};">
                        Remove Photo
                    </button>
                </div>
                <div class="photo-hint">JPG, PNG, or WebP. Maximum file size 10 MB.</div>
                <div id="photoError" class="photo-error" role="alert"></div>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="analytic-card profile-card">
        <h3 class="profile-card-title">Personal Information</h3>
        <form id="personalInfoForm" onsubmit="updateAdminProfile(event)" novalidate>
            <div id="profileGeneralError" class="pw-general-error" style="margin-bottom: 16px;" role="alert"></div>
            <div class="profile-info-grid">
                <div class="profile-field">
                    <label class="profile-label" for="profFirstName">First Name</label>
                    <input type="text" id="profFirstName" class="profile-input" value="{{ $adminUser->first_name }}" placeholder="Enter first name" required>
                    <div id="errFirstName" class="field-error" role="alert"></div>
                </div>
                <div class="profile-field">
                    <label class="profile-label" for="profMiddleName">Middle Name (Optional)</label>
                    <input type="text" id="profMiddleName" class="profile-input" value="{{ $adminUser->middle_name }}" placeholder="Enter middle name">
                    <div id="errMiddleName" class="field-error" role="alert"></div>
                </div>
                <div class="profile-field profile-col-full">
                    <label class="profile-label" for="profLastName">Last Name</label>
                    <input type="text" id="profLastName" class="profile-input" value="{{ $adminUser->last_name }}" placeholder="Enter last name" required>
                    <div id="errLastName" class="field-error" role="alert"></div>
                </div>
                <div class="profile-field">
                    <label class="profile-label" for="profEmail">Primary Email</label>
                    <input type="email" id="profEmail" class="profile-input" value="{{ $adminUser->email }}" placeholder="Enter email address" required>
                    <div id="errEmail" class="field-error" role="alert"></div>
                </div>
                <div class="profile-field">
                    <label class="profile-label" for="profContact">Contact Number</label>
                    <input type="text" id="profContact" class="profile-input" value="{{ $adminUser->contact_number }}" placeholder="e.g. 0917 123 4567">
                    <div id="errContact" class="field-error" role="alert"></div>
                </div>
            </div>
            <div class="pw-actions" style="margin-top: 20px;">
                <button type="submit" id="btnSaveProfile" class="btn btn-primary pw-submit-btn">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Security -->
    <div class="analytic-card profile-card">
        <h3 class="profile-card-title">Security &amp; Password</h3>
        <form id="passwordUpdateForm" onsubmit="updateAdminPassword(event)" class="pw-form-stack" novalidate>
            <div id="pwGeneralError" class="pw-general-error" role="alert"></div>

            <div class="profile-field">
                <label class="profile-label" for="pwCurrent">Current Password</label>
                <div class="pw-input-wrap">
                    <input type="password" id="pwCurrent" class="profile-input" placeholder="Enter your current password" autocomplete="current-password" required>
                    <button type="button" class="pw-toggle-btn" onclick="toggleProfilePw('pwCurrent')" aria-label="Show or hide current password">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div id="errCurrent" class="field-error" role="alert"></div>
            </div>

            <div class="profile-field">
                <label class="profile-label" for="pwNew">New Password (min. 8 characters)</label>
                <div class="pw-input-wrap">
                    <input type="password" id="pwNew" class="profile-input" placeholder="Enter your new password" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="pw-toggle-btn" onclick="toggleProfilePw('pwNew')" aria-label="Show or hide new password">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div id="errNew" class="field-error" role="alert"></div>
            </div>

            <div class="profile-field">
                <label class="profile-label" for="pwConfirm">Confirm New Password</label>
                <div class="pw-input-wrap">
                    <input type="password" id="pwConfirm" class="profile-input" placeholder="Re-type your new password" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="pw-toggle-btn" onclick="toggleProfilePw('pwConfirm')" aria-label="Show or hide confirm password">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div id="errConfirm" class="field-error" role="alert"></div>
            </div>

            <div class="pw-actions">
                <button type="submit" id="btnUpdatePw" class="btn btn-primary pw-submit-btn">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let adminDisplayName = @json($adminUser->name);
    let adminInitials = @json($initials);

    function syncAdminAvatars(photoUrl, initials) {
        const overlayHtml = `
            <div class="avatar-upload-overlay">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Change</span>
            </div>
        `;

        const preview = document.getElementById('adminProfileAvatarPreview');
        if (preview) {
            preview.innerHTML = (photoUrl
                ? `<img src="${photoUrl}" alt="${adminDisplayName}">`
                : `<span>${initials}</span>`) + overlayHtml;
        }

        document.querySelectorAll('.js-admin-avatar').forEach(el => {
            el.innerHTML = photoUrl
                ? `<img src="${photoUrl}" alt="${adminDisplayName}">`
                : initials;
        });

        const removeBtn = document.getElementById('btnRemovePhoto');
        if (removeBtn) {
            removeBtn.style.display = photoUrl ? 'inline-flex' : 'none';
        }
    }

    async function uploadAdminPhoto(input) {
        const errEl = document.getElementById('photoError');
        const btn = document.getElementById('btnChangePhoto');
        errEl.style.display = 'none';
        errEl.textContent = '';

        const file = input.files && input.files[0];
        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            errEl.textContent = 'Please select a JPG, PNG, or WebP image.';
            errEl.style.display = 'block';
            input.value = '';
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            errEl.textContent = 'Profile image must be 10 MB or smaller.';
            errEl.style.display = 'block';
            input.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('photo', file);

        btn.disabled = true;
        btn.querySelector('span').textContent = 'Uploading...';

        try {
            const res = await fetch('/admin/profile/photo', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const data = await res.json().catch(() => ({}));

            if (res.ok && data.success) {
                syncAdminAvatars(data.photo_url, adminInitials);
                Swal.fire({
                    icon: 'success',
                    title: 'Profile Photo Updated',
                    text: 'Your new profile image is now live.',
                    confirmButtonColor: '#1a2e4a',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                errEl.textContent = data.message || 'Unable to upload photo. Please try again.';
                errEl.style.display = 'block';
            }
        } catch (err) {
            console.error(err);
            errEl.textContent = 'A network error occurred while uploading. Please try again.';
            errEl.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Change Photo';
            input.value = '';
        }
    }

    async function removeAdminPhoto() {
        const result = await Swal.fire({
            title: 'Remove profile photo?',
            text: 'Your avatar will revert back to your initials.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, remove'
        });

        if (!result.isConfirmed) return;

        try {
            const res = await fetch('/admin/profile/photo', {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await res.json().catch(() => ({}));

            if (res.ok && data.success) {
                syncAdminAvatars(null, data.initials || adminInitials);
                Swal.fire({
                    icon: 'success',
                    title: 'Photo Removed',
                    text: 'Your profile photo has been removed.',
                    confirmButtonColor: '#1a2e4a',
                    timer: 1800,
                    showConfirmButton: false
                });
            }
        } catch (err) {
            console.error(err);
        }
    }

    function toggleProfilePw(inputId) {
        const el = document.getElementById(inputId);
        if (!el) return;
        el.type = el.type === 'password' ? 'text' : 'password';
    }

    function setFieldError(inputId, errorId, message) {
        const input = document.getElementById(inputId);
        const err = document.getElementById(errorId);
        if (input) input.classList.add('is-invalid');
        if (err) {
            err.textContent = message;
            err.classList.add('visible');
        }
    }

    function clearFieldError(inputId, errorId) {
        const input = document.getElementById(inputId);
        const err = document.getElementById(errorId);
        if (input) input.classList.remove('is-invalid');
        if (err) {
            err.textContent = '';
            err.classList.remove('visible');
        }
    }

    function clearAllPasswordErrors() {
        clearFieldError('pwCurrent', 'errCurrent');
        clearFieldError('pwNew', 'errNew');
        clearFieldError('pwConfirm', 'errConfirm');
        const general = document.getElementById('pwGeneralError');
        if (general) {
            general.style.display = 'none';
            general.textContent = '';
        }
    }

    function clearAllProfileErrors() {
        clearFieldError('profFirstName', 'errFirstName');
        clearFieldError('profMiddleName', 'errMiddleName');
        clearFieldError('profLastName', 'errLastName');
        clearFieldError('profEmail', 'errEmail');
        clearFieldError('profContact', 'errContact');
        const general = document.getElementById('profileGeneralError');
        if (general) {
            general.style.display = 'none';
            general.textContent = '';
        }
    }

    document.getElementById('profFirstName').addEventListener('input', () => clearFieldError('profFirstName', 'errFirstName'));
    document.getElementById('profMiddleName').addEventListener('input', () => clearFieldError('profMiddleName', 'errMiddleName'));
    document.getElementById('profLastName').addEventListener('input', () => clearFieldError('profLastName', 'errLastName'));
    document.getElementById('profEmail').addEventListener('input', () => clearFieldError('profEmail', 'errEmail'));
    document.getElementById('profContact').addEventListener('input', () => clearFieldError('profContact', 'errContact'));

    async function updateAdminProfile(e) {
        e.preventDefault();
        clearAllProfileErrors();

        const firstName = document.getElementById('profFirstName').value.trim();
        const middleName = document.getElementById('profMiddleName').value.trim();
        const lastName = document.getElementById('profLastName').value.trim();
        const email = document.getElementById('profEmail').value.trim();
        const contact = document.getElementById('profContact').value.trim();
        const generalErr = document.getElementById('profileGeneralError');
        const btn = document.getElementById('btnSaveProfile');

        let firstInvalid = null;
        if (!firstName) {
            setFieldError('profFirstName', 'errFirstName', 'Please enter your first name.');
            firstInvalid = firstInvalid || 'profFirstName';
        }
        if (!lastName) {
            setFieldError('profLastName', 'errLastName', 'Please enter your last name.');
            firstInvalid = firstInvalid || 'profLastName';
        }
        if (!email) {
            setFieldError('profEmail', 'errEmail', 'Please enter your email address.');
            firstInvalid = firstInvalid || 'profEmail';
        }

        if (firstInvalid) {
            document.getElementById(firstInvalid).focus();
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Saving...';

        try {
            const res = await fetch('/admin/profile', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    first_name: firstName,
                    middle_name: middleName || null,
                    last_name: lastName,
                    email: email,
                    contact_number: contact || null
                })
            });

            const data = await res.json().catch(() => ({}));

            if (res.ok && data.success && data.user) {
                adminDisplayName = data.user.name;
                adminInitials = data.user.initials;

                const metaName = document.getElementById('photoMetaName');
                const metaSub = document.getElementById('photoMetaSub');
                if (metaName) metaName.textContent = data.user.name;
                if (metaSub) metaSub.innerHTML = `${data.user.email} &middot; Administrator`;

                document.querySelectorAll('.admin-profile-name, .admin-profile-dropdown-name').forEach(el => {
                    el.textContent = data.user.name;
                });
                document.querySelectorAll('.admin-profile-dropdown-email').forEach(el => {
                    el.textContent = data.user.email;
                });

                if (!data.user.has_photo) {
                    syncAdminAvatars(null, data.user.initials);
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Profile Updated',
                    text: 'Your personal information has been saved.',
                    confirmButtonColor: '#1a2e4a',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                const errors = data.errors || {};
                let handled = false;
                let focusTarget = null;
                const fieldMap = {
                    first_name: ['profFirstName', 'errFirstName'],
                    middle_name: ['profMiddleName', 'errMiddleName'],
                    last_name: ['profLastName', 'errLastName'],
                    email: ['profEmail', 'errEmail'],
                    contact_number: ['profContact', 'errContact']
                };

                Object.entries(fieldMap).forEach(([key, [inputId, errId]]) => {
                    if (errors[key] && errors[key].length) {
                        setFieldError(inputId, errId, errors[key][0]);
                        focusTarget = focusTarget || inputId;
                        handled = true;
                    }
                });

                if (!handled) {
                    generalErr.textContent = data.message || 'Unable to save profile changes. Please try again.';
                    generalErr.style.display = 'block';
                }

                if (focusTarget) {
                    document.getElementById(focusTarget).focus();
                }
            }
        } catch (err) {
            console.error(err);
            generalErr.textContent = 'A network error occurred. Please try again.';
            generalErr.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Save Changes';
        }
    }

    document.getElementById('pwCurrent').addEventListener('input', () => clearFieldError('pwCurrent', 'errCurrent'));
    document.getElementById('pwNew').addEventListener('input', () => clearFieldError('pwNew', 'errNew'));
    document.getElementById('pwConfirm').addEventListener('input', () => clearFieldError('pwConfirm', 'errConfirm'));

    async function updateAdminPassword(e) {
        e.preventDefault();
        clearAllPasswordErrors();

        const currentPw = document.getElementById('pwCurrent').value;
        const newPw = document.getElementById('pwNew').value;
        const confirmPw = document.getElementById('pwConfirm').value;
        const generalErr = document.getElementById('pwGeneralError');
        const btn = document.getElementById('btnUpdatePw');

        let firstInvalid = null;

        if (!currentPw) {
            setFieldError('pwCurrent', 'errCurrent', 'Please enter your current password.');
            firstInvalid = firstInvalid || 'pwCurrent';
        }
        if (!newPw) {
            setFieldError('pwNew', 'errNew', 'Please enter a new password.');
            firstInvalid = firstInvalid || 'pwNew';
        } else if (newPw.length < 8) {
            setFieldError('pwNew', 'errNew', 'New password must be at least 8 characters long.');
            firstInvalid = firstInvalid || 'pwNew';
        } else if (currentPw && newPw === currentPw) {
            setFieldError('pwNew', 'errNew', 'New password must be different from your current password.');
            firstInvalid = firstInvalid || 'pwNew';
        }
        if (!confirmPw) {
            setFieldError('pwConfirm', 'errConfirm', 'Please re-type your new password to confirm.');
            firstInvalid = firstInvalid || 'pwConfirm';
        } else if (newPw !== confirmPw) {
            setFieldError('pwConfirm', 'errConfirm', 'Confirm New Password does not match your new password.');
            firstInvalid = firstInvalid || 'pwConfirm';
        }

        if (firstInvalid) {
            document.getElementById(firstInvalid).focus();
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Updating...';

        try {
            const res = await fetch('/admin/profile/password', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    current_password: currentPw,
                    password: newPw,
                    password_confirmation: confirmPw
                })
            });

            const data = await res.json().catch(() => ({}));

            if (res.ok && data.success) {
                document.getElementById('passwordUpdateForm').reset();
                clearAllPasswordErrors();
                Swal.fire({
                    icon: 'success',
                    title: 'Password Updated',
                    text: 'Your account password has been updated securely.',
                    confirmButtonColor: '#1a2e4a'
                });
            } else {
                const errors = data.errors || {};
                let handled = false;
                let focusTarget = null;

                if (errors.current_password && errors.current_password.length) {
                    setFieldError('pwCurrent', 'errCurrent', errors.current_password[0]);
                    focusTarget = focusTarget || 'pwCurrent';
                    handled = true;
                }

                if (errors.password && errors.password.length) {
                    const pwMsg = errors.password[0];
                    if (pwMsg.toLowerCase().includes('match') || pwMsg.toLowerCase().includes('confirm')) {
                        setFieldError('pwConfirm', 'errConfirm', pwMsg);
                        focusTarget = focusTarget || 'pwConfirm';
                    } else {
                        setFieldError('pwNew', 'errNew', pwMsg);
                        focusTarget = focusTarget || 'pwNew';
                    }
                    handled = true;
                }

                if (!handled) {
                    generalErr.textContent = data.message || 'Unable to update password. Please check your entries and try again.';
                    generalErr.style.display = 'block';
                }

                if (focusTarget) {
                    document.getElementById(focusTarget).focus();
                }
            }
        } catch (errObj) {
            console.error(errObj);
            generalErr.textContent = 'A network error occurred. Please try again.';
            generalErr.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Update Password';
        }
    }
</script>
@endsection
