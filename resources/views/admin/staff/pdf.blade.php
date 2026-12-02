<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Staff List</title>
    <style>
        @page { margin: 36pt; }
        body { font: 10pt "DejaVu Sans", sans-serif; color: #172033; }
        h1 { font-size: 20pt; margin: 0 0 14pt; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        th, td { text-align: left; padding: 6pt 8pt; overflow-wrap: break-word; }
        th { color: white; background: #17365d; }
        td { border-bottom: 1px solid #dfe5eb; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <h1>Staff List</h1>
    <table>
        <thead>
            <tr><th style="width: 25%">Staff ID</th><th>Staff Name</th></tr>
        </thead>
        <tbody>
            @forelse ($staff as $member)
                <tr><td>{{ $member->staff_id }}</td><td>{{ $member->full_name }}</td></tr>
            @empty
                <tr><td colspan="2">No staff records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
