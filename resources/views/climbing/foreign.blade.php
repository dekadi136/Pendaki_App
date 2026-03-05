<!DOCTYPE html>
<html>

<head>
    <title>Registrasi Domestik</title>
</head>

<body>

    <h2>Form Registrasi Pendaki Mancanegara</h2>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('climbing.domestic.store') }}">
        @csrf

        <div>
            <label>Nama:</label>
            <input type="text" name="name" required>
        </div>

        <br>

        <div>
            <label>Asal:</label>
            <input type="text" name="residence" required>
        </div>

        <br>

        <div>
            <label>Group (Optional):</label>
            <select name="group_id">
                <option value="">-- Tanpa Group --</option>
                @foreach ($groups as $group)
                    <option value="{{ $group->id }}">
                        Group ID {{ $group->id }} - {{ $group->climbing_date }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <button type="submit">Daftar Mancanegara</button>
    </form>

</body>

</html>
