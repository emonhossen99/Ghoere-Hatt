<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Screen Locked | {{ $generalsetting->name ?? config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    @if(!empty($generalsetting->favicon))
    <link rel="shortcut icon" href="{{ asset($generalsetting->favicon) }}" />
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="{{ asset('public/backEnd/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('public/backEnd/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        * { box-sizing: border-box; font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        body.sc-lock-page {
            min-height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.28), transparent 45%),
                        radial-gradient(circle at bottom left, rgba(254, 82, 0, 0.16), transparent 45%),
                        linear-gradient(135deg, #0b1120 0%, #0f172a 55%, #1e293b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #0f172a;
        }
        .sc-lock-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden;
        }
        .sc-lock-top {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 26px 24px 22px;
            text-align: center;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sc-lock-brand {
            display: inline-block;
            background: rgba(255, 255, 255, 0.96);
            padding: 6px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .sc-lock-brand img { max-height: 34px; width: auto; }
        .sc-lock-avatar-wrap {
            position: relative;
            width: 72px;
            height: 72px;
            margin: 0 auto 10px;
        }
        .sc-lock-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.25);
            background: #334155;
        }
        .sc-lock-badge {
            position: absolute;
            right: -2px;
            bottom: -2px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f59e0b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            border: 2px solid #0f172a;
        }
        .sc-lock-top h4 { font-size: 17px; font-weight: 700; margin: 0 0 3px; color: #ffffff; }
        .sc-lock-top p { font-size: 13px; color: #94a3b8; margin: 0; }
        .sc-lock-body { padding: 26px 24px; }
        .sc-lock-input-group .form-control {
            height: 44px;
            border-radius: 6px 0 0 6px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
        }
        .sc-lock-input-group .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }
        .sc-lock-eye {
            border: 1px solid #cbd5e1;
            border-left: 0;
            background: #f8fafc;
            border-radius: 0 6px 6px 0;
            padding: 0 14px;
            cursor: pointer;
            color: #64748b;
        }
        .sc-lock-btn {
            height: 44px;
            border-radius: 6px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: 0;
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            width: 100%;
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.28);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .sc-lock-btn:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(79, 70, 229, 0.36); }
        .sc-lock-footer {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body class="sc-lock-page">
    @php $lockedUser = Auth::user(); @endphp
    <div class="sc-lock-card">
        <div class="sc-lock-top">
            <div class="sc-lock-brand">
                <img src="{{ asset($generalsetting->dark_logo ?? ($generalsetting->white_logo ?? '')) }}" alt="{{ $generalsetting->name ?? 'Admin Panel' }}" />
            </div>
            <div class="sc-lock-avatar-wrap">
                <img src="{{ \App\Helpers\MediaHelper::url($lockedUser?->image, 'avatar') }}" alt="{{ $lockedUser?->name ?? 'Admin' }}" class="sc-lock-avatar" />
                <span class="sc-lock-badge"><i class="fe-lock"></i></span>
            </div>
            <h4>{{ $lockedUser?->name ?? 'Administrator' }}</h4>
            <p>Session locked. Enter your password to unlock.</p>
        </div>

        <div class="sc-lock-body">
            <form method="POST" action="{{ route('unlocked') }}">
                @csrf
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold" style="font-size:13px;">Password</label>
                    <div class="input-group sc-lock-input-group">
                        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" value="{{ old('password') }}" required autocomplete="current-password" autofocus placeholder="Enter your password" />
                        <button type="button" class="sc-lock-eye" id="toggleLockPass" aria-label="Show password">
                            <i class="fe-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback d-block mt-1"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3 d-flex align-items-center justify-content-between">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="checkbox-signin" value="1" name="remember" checked />
                        <label class="form-check-label text-muted" style="font-size:13px;" for="checkbox-signin">Keep session active</label>
                    </div>
                </div>

                <button class="sc-lock-btn" type="submit">
                    <i class="fe-unlock me-1"></i> Unlock Panel
                </button>
            </form>

            <div class="sc-lock-footer">
                Not {{ $lockedUser?->name ?? 'you' }}?
                <a href="{{ route('logout') }}" class="fw-semibold text-decoration-none" style="color:#4f46e5;"
                   onclick="event.preventDefault(); document.getElementById('lock-logout-form').submit();">Sign Out</a>
                <form id="lock-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('toggleLockPass')?.addEventListener('click', function () {
        var input = document.getElementById('password');
        var icon = this.querySelector('i');
        if (!input) return;
        var isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        if (icon) icon.className = isPass ? 'fe-eye-off' : 'fe-eye';
    });
    </script>
</body>
</html>