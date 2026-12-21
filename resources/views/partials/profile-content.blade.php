<link rel="stylesheet" href="{{ asset('css/admin-finance.css') }}?v={{ filemtime(public_path('css/admin-finance.css')) }}">
<style>
    .profile-page-wrap {
        max-width: 800px;
        margin: 0 auto;
        width: 100%;
        box-sizing: border-box;
    }

    .profile-page-header {
        margin-bottom: 28px;
    }

    .profile-page-header h1 {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.2;
    }

    .profile-page-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
        line-height: 1.5;
    }

    .profile-card {
        padding: 28px 32px;
        margin-bottom: 24px;
        box-sizing: border-box;
        width: 100%;
    }

    .profile-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 20px 0;
    }

    .profile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 20px;
    }

    .profile-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .profile-field-full {
        grid-column: 1 / -1;
    }

    .profile-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .profile-input {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        min-height: 44px;
        padding: 10px 14px;
        font-size: 14px;
        color: #0f172a;
        border-radius: 10px;
    }

    .profile-input-readonly {
        background-color: #f1f5f9 !important;
        color: #334155;
        cursor: not-allowed;
    }

    .profile-pw-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .profile-pw-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 4px;
    }

    .profile-submit-btn {
        padding: 11px 24px;
        min-height: 44px;
        font-weight: 700;
        border-radius: 10px;
        justify-content: center;
    }

    @media (max-width: 640px) {
        .profile-page-header {
            margin-bottom: 18px;
        }

        .profile-page-header h1 {
            font-size: 22px;
        }

        .profile-page-header p {
            font-size: 13px;
        }

        .profile-card {
            padding: 18px 16px;
            margin-bottom: 16px;
            border-radius: 14px;
        }

        .profile-card-title {
            font-size: 15px;
            margin-bottom: 16px;
        }

        .profile-info-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .profile-input {
            font-size: 16px;
        }

        .profile-pw-form {
            gap: 14px;
        }

        .profile-pw-actions {
            justify-content: stretch;
        }

        .profile-submit-btn {
            width: 100%;
        }
    }
</style>

<div class="fade-in profile-page-wrap">
    <div class="profile-page-header">
        <h1>Account Settings</h1>
        <p>Manage your personal information and portal security.</p>
    </div>

    <!-- Personal Info -->
    <div class="analytic-card profile-card">
        <h3 class="profile-card-title">Personal Information</h3>
        <form class="profile-info-grid">
            <div class="profile-field profile-field-full">
                <label for="profName" class="profile-label">Full Name</label>
                <input type="text" id="profName" class="filter-select profile-input profile-input-readonly" value="{{ \Illuminate\Support\Facades\Auth::user()->name }}" readonly>
            </div>
            <div class="profile-field">
                <label for="profEmail" class="profile-label">Primary Email</label>
                <input type="email" id="profEmail" class="filter-select profile-input profile-input-readonly" value="{{ \Illuminate\Support\Facades\Auth::user()->email }}" readonly>
            </div>
            <div class="profile-field">
                <label for="profContact" class="profile-label">Contact Number</label>
                <input type="text" id="profContact" class="filter-select profile-input profile-input-readonly" value="{{ \Illuminate\Support\Facades\Auth::user()->contact_number }}" placeholder="Not provided" readonly>
            </div>
        </form>
    </div>

    <!-- Security -->
    <div class="analytic-card profile-card">
        <h3 class="profile-card-title">Security &amp; Password</h3>
        <form id="passwordUpdateForm" onsubmit="updatePortalPassword(event)" class="profile-pw-form">
            <div class="profile-field">
                <label for="pwCurrent" class="profile-label">Current Password</label>
                <input type="password" id="pwCurrent" class="filter-select profile-input" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            <div class="profile-field">
                <label for="pwNew" class="profile-label">New Password (min. 8 characters)</label>
                <input type="password" id="pwNew" class="filter-select profile-input" placeholder="••••••••" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="profile-field">
                <label for="pwConfirm" class="profile-label">Confirm New Password</label>
                <input type="password" id="pwConfirm" class="filter-select profile-input" placeholder="••••••••" minlength="8" autocomplete="new-password" required>
            </div>
            <div id="pwError" style="font-size: 12px; font-weight: 600; color: #ef4444; display: none;"></div>
            <div class="profile-pw-actions">
                <button type="submit" id="btnUpdatePw" class="btn btn-primary profile-submit-btn" style="background: {{ $accentColor ?? 'var(--primary, #1a2e4a)' }}; border-color: {{ $accentColor ?? 'var(--primary, #1a2e4a)' }};">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    async function updatePortalPassword(e) {
        e.preventDefault();
        const currentPw = document.getElementById('pwCurrent').value;
        const newPw = document.getElementById('pwNew').value;
        const confirmPw = document.getElementById('pwConfirm').value;
        const err = document.getElementById('pwError');
        const btn = document.getElementById('btnUpdatePw');

        err.style.display = 'none';
        err.textContent = '';

        if (newPw !== confirmPw) {
            err.textContent = 'New passwords do not match.';
            err.style.display = 'block';
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Updating...';

        try {
            const res = await fetch(@json($passwordUpdateUrl), {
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

            const data = await res.json();

            if (res.ok && data.success) {
                document.getElementById('passwordUpdateForm').reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Password Updated',
                    text: 'Your account password has been updated securely.',
                    confirmButtonColor: @json($confirmButtonColor ?? '#1a2e4a')
                });
            } else {
                err.textContent = data.message || 'Unable to update password. Please check your current password.';
                err.style.display = 'block';
            }
        } catch (errObj) {
            console.error(errObj);
            err.textContent = 'A network error occurred. Please try again.';
            err.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Update Password';
        }
    }
</script>
