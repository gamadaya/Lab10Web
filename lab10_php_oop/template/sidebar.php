<nav>
    <?php if (Auth::check()): ?>
        <p class="user">Masuk sebagai:<br><strong><?= e(Auth::user()["nama"]) ?></strong> (<?= e(Auth::user()["role"]) ?>)
        </p>
        <a class="<?= $routeKey === 'dashboard/index' ? 'active' : '' ?>"
            href="<?= BASE_URL ?>dashboard/index">Dashboard</a>
        <a class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/index">Daftar Barang</a>
        <a class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/tambah">Tambah
            Barang</a>
        <a class="<?= $routeKey === 'profil/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>profil/index">Profil</a>
        <?php if (Auth::user()["role"] === "admin"): ?>
            <a class="<?= $routeKey === 'admin/kelola' ? 'active' : '' ?>" href="<?= BASE_URL ?>admin/kelola">Kelola User</a>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>auth/logout">
            <input type="hidden" name="csrf" value="<?= e(Form::token()) ?>">
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <a class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/index">Daftar Barang</a>
        <a class="<?= $routeKey === 'barang/api-demo' ? 'active' : '' ?>" href="<?= BASE_URL ?>barang/api-demo">Demo API</a>
        <a class="<?= $routeKey === 'auth/login' ? 'active' : '' ?>" href="<?= BASE_URL ?>auth/login">Login</a>
        <a class="<?= $routeKey === 'auth/register' ? 'active' : '' ?>" href="<?= BASE_URL ?>auth/register">Registrasi</a>
    <?php endif; ?>
</nav>