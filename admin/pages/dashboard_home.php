<div class="card" style="padding:22px; border-radius:14px; background:#fff; box-shadow:0 6px 18px rgba(0,0,0,0.08);">

    <h2 style="margin-bottom:6px;">🏠 St. John Admin Control Center</h2>

    <p style="color:#555; margin-top:0;">
        Welcome back, <b><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></b>.
        You are operating the full church digital management system.
    </p>

    <hr style="margin:16px 0;">

    <!-- ================= SYSTEM OVERVIEW ================= -->
    <h3 style="margin-bottom:10px;">📊 System Modules</h3>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
        gap:10px;
        color:#333;
        font-size:14px;
        line-height:1.6;
    ">

        <div>🏠 <b>Dashboard</b><br><span style="color:#666;">System overview & stats</span></div>
        <div>🏠 <b>Home Manager</b><br><span style="color:#666;">Homepage content control</span></div>
        <div>💬 <b>Chatbot</b><br><span style="color:#666;">AI assistant system</span></div>
        <div>📢 <b>Announcements</b><br><span style="color:#666;">Church-wide notices</span></div>
        <div>👥 <b>Youth</b><br><span style="color:#666;">Youth engagement module</span></div>
        <div>🛍 <b>Youth Store</b><br><span style="color:#666;">Digital store system</span></div>
        <div>🎶 <b>Choir</b><br><span style="color:#666;">Choir media & updates</span></div>
        <div>📁 <b>Projects</b><br><span style="color:#666;">Church projects tracking</span></div>
        <div>⛪ <b>PMC</b><br><span style="color:#666;">Parish coordination</span></div>
        <div>📚 <b>Education</b><br><span style="color:#666;">Learning resources</span></div>
        <div>📍 <b>Outstations</b><br><span style="color:#666;">Branch management</span></div>
        <div>ℹ <b>About</b><br><span style="color:#666;">Church information</span></div>
        <div>📞 <b>Contact</b><br><span style="color:#666;">Communication system</span></div>
        <div>👤 <b>Profile</b><br><span style="color:#666;">Admin settings</span></div>

    </div>

    <hr style="margin:18px 0;">

    <!-- ================= HOME CONTROLLER ================= -->
    <h3 style="margin-bottom:10px;">⚙️ Home Control Center</h3>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
        gap:12px;
        margin-top:10px;
    ">

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            🎞 <b>Slider</b><br><span style="font-size:12px;color:#666;">Image rotation</span>
        </div>

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            🎥 <b>Videos</b><br><span style="font-size:12px;color:#666;">Media uploads</span>
        </div>

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            🔗 <b>Links</b><br><span style="font-size:12px;color:#666;">External resources</span>
        </div>

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            🚨 <b>Alerts</b><br><span style="font-size:12px;color:#666;">Urgent messages</span>
        </div>

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            ⛪ <b>Mass</b><br><span style="font-size:12px;color:#666;">Service schedules</span>
        </div>

        <div style="padding:12px; border-radius:10px; background:#f6f6f6;">
            ✝ <b>Sacraments</b><br><span style="font-size:12px;color:#666;">Church sacraments</span>
        </div>

    </div>

    <hr style="margin:18px 0;">

    <!-- OPTIONAL SIDEBAR SUMMARY -->
    <h3 style="margin-bottom:10px;">🧭 Quick Navigation Snapshot</h3>

    <div style="
        display:flex;
        flex-wrap:wrap;
        gap:8px;
        font-size:13px;
        color:#444;
    ">

        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Dashboard</span>
        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Home Manager</span>
        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Chatbot</span>
        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Announcements</span>
        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Youth</span>
        <span style="background:#f1f1f1;padding:6px 10px;border-radius:20px;">Profile</span>

    </div>

</div>