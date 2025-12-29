<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Product List</h2>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>File</th>
                <th>Download</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $da)
                <tr>
                    <td>{{ $da->name }}</td>
                    <td>{{ $da->description }}</td>

                    <!-- VIEW FILE -->
                     <td>
            @if ($da->hasMedia('files'))
                <a href="{{ $da->getFirstMediaUrl('files') }}" target="_blank">
                    <img
                        src="{{ $da->getFirstMediaUrl('files', 'thumb') }}"
                        alt="preview"
                        style="width:70px;height:70px;object-fit:cover;border-radius:35px;cursor:pointer;"
                    >
                    View
                </a>
            @else
                <span class="text-muted">No file</span>
            @endif
        </td>
                    <!-- DOWNLOAD FILE -->
                    <td>
                        @if($da->hasMedia('files'))
                            <a href="{{ route('media.download', $da->getFirstMedia('files')->id) }}"
                               class="btn btn-sm btn-success">
                                Download
                            </a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
