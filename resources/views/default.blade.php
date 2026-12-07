<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
        <div class="bi-house-fill me-3 fs-1"></div>
        <h4 class="mb-0">Well done! this is {{ $pageTitle }}.</h4>
    </div>
</div>

<div class="container mt-4">
    <h4>My Profile</h4>

    <hr>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>Name</strong>
                <p>{{ Auth::user()->name }}</p>
            </div>

            <div class="mb-3">
                <strong>Email</strong>
                <p>{{ Auth::user()->email }}</p>
            </div>

        </div>
    </div>
</div>
