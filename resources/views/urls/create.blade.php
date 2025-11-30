<x-app-layout>
    <style>
        .card {
            max-width: 480px;
            margin: 40px auto;
            padding: 24px 28px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border: 1px solid #e5e7eb;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .card h1 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .card p {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 16px;
        }

        .field {
            margin-bottom: 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .field label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .field input {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .field input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 1px rgba(37,99,235,0.25);
        }

        .btn-primary {
            border: none;
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 14px;
            font-weight: 600;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .alert-success, .alert-error {
            font-size: 13px;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 12px;
        }

        .alert-success {
            background: #ecfdf3;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
        }
    </style>

    <div class="card">
        <h1>Create Short URL</h1>
        <p>Enter a long URL and we’ll generate a short link for you.</p>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('urls.store') }}">
            @csrf

            <div class="field">
                <label>Original URL</label>
                <input
                    type="url"
                    name="original_url"
                    value="{{ old('original_url') }}"
                    placeholder="https://example.com/very/long/url"
                    required
                >
            </div>

            <button type="submit" class="btn-primary">
                Generate Short URL
            </button>
        </form>
    </div>
    </x-app-layout>
