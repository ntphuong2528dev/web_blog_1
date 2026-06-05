<form method="POST">
@csrf
<input name="email" placeholder="Email" class="form-control mb-2">
<input type="password" name="password" placeholder="Password" class="form-control mb-2">
<button class="btn btn-primary">Login</button>
</form>
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
