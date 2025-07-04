@if ($errors->count())
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger" style="display: flex;align-items: center;justify-content: space-between;">
            <div class="txt-danger">{{ $error }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                style="margin-top: 16px;"></button>
        </div>
    @endforeach
@endif


@if (session()->has('success'))
    <div class="alert alert-success" style="display: flex;align-items: center;justify-content: space-between;">
        <div class="txt-success">{{ session()->get('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="margin-top: 16px;"></button>
    </div>
@endif


@if (session()->has('error'))
    <div class="alert alert-danger" style="display: flex;align-items: center;justify-content: space-between;">
        <div class="txt-danger">{{ session()->get('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            style="margin-top: 16px;"></button>
    </div>
@endif
