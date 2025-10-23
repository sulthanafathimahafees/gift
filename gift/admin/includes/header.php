<header class="admin-header">
    <div class="logo">
        <a href="../index.php" target="_blank">
            <h1>Gift<span>Shop</span> Admin</h1>
        </a>
    </div>
    <div class="header-actions">
        <div class="dropdown">
            <button class="dropdown-toggle">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['user_name']; ?></span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-menu">
                <a href="../profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header>