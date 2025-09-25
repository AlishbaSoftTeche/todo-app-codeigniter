<?= $this->include('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <h3 class="mb-3">Login</h3>
        <form method="post" action="<?= base_url('doLogin') ?>">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 text-center">
            Don’t have an account? <a href="<?= base_url('register') ?>">Register</a>
        </p>
    </div>
</div>

<?= $this->include('templates/footer') ?>
