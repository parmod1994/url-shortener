<x-app-layout>


    <style>
        .invite-wrapper {
            max-width: 480px;
            margin: 40px auto;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .invite-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border: 1px solid #e5e7eb;
        }

        .invite-title {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .invite-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 16px;
        }

        .invite-field {
            margin-bottom: 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .invite-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .invite-input,
        .invite-select {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .invite-input:focus,
        .invite-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 1px rgba(37,99,235,0.25);
        }

        .invite-button {
            display: inline-block;
            border: none;
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 14px;
            font-weight: 600;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
            margin-top: 8px;
        }

        .invite-button:hover {
            background: #1d4ed8;
        }

        .invite-errors {
            background: #fef2f2;
            color: #b91c1c;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .invite-success {
            background: #ecfdf3;
            color: #166534;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 12px;
        }
    </style>

    <div class="invite-wrapper">
        <div class="invite-card">
            <h1 class="invite-title">
              @if(auth()->user()->hasRole('SuperAdmin'))
                   Create  Company
                @elseif(auth()->user()->hasRole('Admin'))
                    Create  Team Member
                @endif  
            </h1>
            <p class="invite-subtitle">
                @if(auth()->user()->hasRole('SuperAdmin'))
                    Create a new company and its first Admin.
                @elseif(auth()->user()->hasRole('Admin'))
                    Add an Admin or Member to your company.
                @endif
            </p>

            {{-- success message --}}
            @if(session('success'))
                <div class="invite-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- validation errors --}}
            @if($errors->any())
                <div class="invite-errors">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('invitations.store') }}">
                @csrf

                       @if(auth()->user()->hasRole('SuperAdmin'))
                   
                    <div class="invite-field">
                        <label class="invite-label">Company Name</label>
                        <input
                            type="text"
                            name="company_name"
                            class="invite-input"
                            value="{{ old('company_name') }}"
                            required
                        >
                    </div>
                @endif
                
                <div class="invite-field">
                    <label class="invite-label">  @if(auth()->user()->hasRole('SuperAdmin')) Admin Name @else Member Name @endif</label>
                    <input
                        type="text"
                        name="name"
                        class="invite-input"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="invite-field">
                    <label class="invite-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="invite-input"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="invite-field">
                    <label class="invite-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="invite-input"
                        required
                    >
                </div>

         

                @if(auth()->user()->hasRole('Admin'))
                   
                    <div class="invite-field">
                        <label class="invite-label">Role for this user</label>
                        <select name="role" class="invite-select">
                            <option value="Admin" {{ old('role') === 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Member" {{ old('role') === 'Member' ? 'selected' : '' }}>Member</option>
                        </select>
                    </div>
                @endif

                <button type="submit" class="invite-button">
                    Send Invitation
                </button>
            </form>
        </div>
    </div>

</x-app-layout>