<?php
$profileUser = $_SESSION['user'] ?? [];
$profileEmail = (string) ($profileUser['email'] ?? '');
$profileName = trim((string) ($profileUser['name'] ?? $profileUser['full_name'] ?? ''));
if ($profileName === '') {
    $profileName = preg_replace('/[._-]+/', ' ', explode('@', $profileEmail)[0] ?? '');
    $profileName = $profileName !== '' ? ucwords($profileName) : 'Utilizator';
}
$profileRole = (string) ($profileUser['role_name'] ?? $profileUser['role'] ?? 'Utilizator');
$profileInitial = function_exists('mb_substr') ? mb_substr($profileName, 0, 1, 'UTF-8') : substr($profileName, 0, 1);
$profileInitial = function_exists('mb_strtoupper') ? mb_strtoupper($profileInitial, 'UTF-8') : strtoupper($profileInitial);
$profileEscape = fn($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<?php if ($profileUser): ?>
    <details class="admin-profile" id="admin-profile">
        <summary class="admin-profile-trigger">
            <span class="admin-profile-avatar" aria-hidden="true"><?= $profileEscape($profileInitial) ?></span>
            <span class="admin-profile-info">
                <strong><?= $profileEscape($profileName) ?></strong>
                <small><?= $profileEscape($profileRole) ?></small>
            </span>
        </summary>
        <div class="admin-profile-dropdown">
            <p class="admin-profile-welcome">Bine ai venit!</p>
            <a href="/logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 4H5v16h5 M13 8l4 4-4 4 M8 12h9"/>
                </svg>
                Logout
            </a>
        </div>
    </details>
    <script>
        (() => {
            const profile = document.getElementById('admin-profile');
            document.addEventListener('click', event => {
                if (!profile.contains(event.target)) profile.open = false;
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && profile.open) {
                    profile.open = false;
                    profile.querySelector('summary').focus();
                }
            });
        })();
    </script>
<?php endif ?>
