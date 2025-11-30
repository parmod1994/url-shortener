   <x-app-layout>
    <style>
        .list-wrapper {
            max-width: 900px;
            margin: 40px auto;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .list-header h1 {
            font-size: 22px;
            margin: 0;
        }

        .btn-small {
            border-radius: 999px;
            border: none;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
        }

        .btn-small:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
        }

        th, td {
            padding: 10px 12px;
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f9fafb;
            font-weight: 600;
            color: #4b5563;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .muted {
            color: #6b7280;
            font-size: 12px;
        }

        .alert-success {
            background: #ecfdf3;
            color: #166534;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 12px;
        }
    </style>

    <div class="list-wrapper">
        <div class="list-header">
            <h1>Short URLs</h1>

            @if(auth()->user()->hasAnyRole(['Admin', 'Member']))
                <a href="{{ route('urls.create') }}" class="btn-small">Generate</a>
            @endif
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Company</th>
                <th>User</th>
                <th>Clicks</th>
            </tr>
            </thead>
            <tbody>
            @forelse($urls as $url)
                <tr>
                    <td>{{ $url->id }}</td>
                    <td>
                        <a href="{{ route('urls.redirect', $url->short_code) }}" target="_blank">
                            {{ route('urls.redirect', $url->short_code) }}
                        </a>
                    </td>
                    <td class="muted">{{ $url->original_url }}</td>
                    <td>{{ $url->company->name ?? '-' }}</td>
                    <td>{{ $url->user->name ?? '-' }}</td>
                    <td>{{ $url->clicks }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="muted">No short URLs yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
   </x-app-layout>
