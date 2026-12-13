<style>
.popup-logout-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.45);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}
.popup-logout-card {
    background: #ffffff;
    padding: 36px 32px;
    border-radius: 16px;
    width: 90%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    animation: munculPopup 0.2s ease-out;
}
@keyframes munculPopup {
    from { transform: scale(0.92); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.popup-logout-icon {
    width: 68px; height: 68px;
    background: #d8ead3;
    color: #2e5a27;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin: 0 auto 18px;
}
.popup-logout-card h2 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #1f2937;
}
.popup-logout-card p {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 24px;
}
.popup-logout-buttons {
    display: flex;
    gap: 14px;
    justify-content: center;
}
.btn-popup-batal, .btn-popup-keluar {
    flex: 1;
    padding: 11px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    display: inline-block;
}
.btn-popup-batal {
    background: #f0f0f0;
    color: #374151;
}
.btn-popup-batal:hover {
    background: #e2e2e2;
}
.btn-popup-keluar {
    background: #d8ead3;
    color: #2e5a27;
}
.btn-popup-keluar:hover {
    background: #c5e0bd;
}
</style>

<!-- Popup Konfirmasi Logout -->
<div id="popupLogout" class="popup-logout-overlay" onclick="tutupPopupLuar(event)">
    <div class="popup-logout-card">
        <div class="popup-logout-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h2>Konfirmasi Keluar</h2>
        <p>Apakah Anda yakin ingin keluar dari akun Anda?</p>
        <div class="popup-logout-buttons">
            <button type="button" class="btn-popup-batal" onclick="tutupModalLogout()">Batal</button>
            <a href="logout.php" class="btn-popup-keluar">Ya, Keluar</a>
        </div>
    </div>
</div>

<script>
function bukaModalLogout(e) {
    if (e) e.preventDefault();
    document.getElementById('popupLogout').style.display = 'flex';
}
function tutupModalLogout() {
    document.getElementById('popupLogout').style.display = 'none';
}
function tutupPopupLuar(e) {
    if (e.target.id === 'popupLogout') {
        tutupModalLogout();
    }
}
</script>
