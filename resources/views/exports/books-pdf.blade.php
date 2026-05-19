<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book Export</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f4f4f4; text-align: left; }
    </style>
</head>
<body>
    <h1>Book Export</h1>
    <table>
        <thead>
            <tr>
                @foreach($fields as $field)
                    <th>{{ ucfirst(str_replace('_', ' ', $field)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    @foreach($fields as $field)
                        <td>
                            @if($field === 'category')
                                {{ $book->category?->name }}
                            @elseif($field === 'created_at')
                                {{ $book->created_at?->toDateTimeString() }}
                            @else
                                {{ $book->{$field} }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
