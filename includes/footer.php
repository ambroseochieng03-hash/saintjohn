<footer class="site-footer">

    <div class="footer-container">

        <!-- LEFT -->
        <div class="footer-box">
            <h3>St. John The Evangelist Catholi Church - Erankau</h3>
            <p>Erankau – Diocese of Ngong</p>
            <p class="small">
                Serving God through faith, community, and love.
            </p>
        </div>

        <!-- CENTER -->
        <div class="footer-box">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="youth_store.php">🛍 Youth Store</a></li>
                <li><a href="announcements.php">Announcements</a></li>
                <li><a href="youth.php">Youth</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <!-- RIGHT -->
        <div class="footer-box">
            <h4>Contact</h4>
            <p>📍 Erankau Parish</p>
            <p>📞 +254 116 268 903</p>
            <p>✉ info@stjohnchurch.org</p>
        </div>

    </div>

    <!-- BOTTOM BAR -->
    <div class="footer-bottom">
        <p>&copy; 2026 St. John The Evangelis | All rights reserved.</p>
    </div>

</footer>

<div class="chat-panel" id="chatPanel">

    <div class="chat-header">
        🤖 Church Assistant
        <span onclick="closeChat()">✖</span>
    </div>

    <div class="chat-body" id="chatBody"></div>

    <div class="chat-input">
        <input type="text" id="chatMessage" placeholder="Type message...">
        <button onclick="sendMessage()">➤</button>
    </div>

</div>

<!-- 🤖 CHATBOT BUTTON (UI ONLY) -->
<div class="chatbot-btn" onclick="openChatbot()">
    💬
</div>

<script>
function openChatbot(){
    document.getElementById("chatPanel").style.display = "flex";
}

function closeChat(){
    document.getElementById("chatPanel").style.display = "none";
}

function sendMessage(){
    let input = document.getElementById("chatMessage");
    let msg = input.value.trim();
    if(msg === '') return;

    let chatBody = document.getElementById("chatBody");

    chatBody.innerHTML += `<div class="msg-user"> ${msg}</div>`;

    input.value = "";

    fetch("chatbot/chat.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "message=" + encodeURIComponent(msg)
    })
    .then(res => res.json())
    .then(data => {
        chatBody.innerHTML += `<div class="msg-bot">Bot: ${data.reply}</div>`;
        chatBody.scrollTop = chatBody.scrollHeight;
    });
}
</script>

<!-- 💬 WHATSAPP BUTTON -->
<a href="https://wa.me/254116268903" target="_blank" class="whatsapp-btn">
    🟢
</a>


<style>
/* =========================
   FOOTER STYLING
========================= */

.site-footer {
    background: #5D0011;
    color: white;
    margin-top: 60px;
    padding-top: 40px;
}

/* MAIN GRID */
.footer-container {
    max-width: 1200px;
    margin: auto;
    display: flex;
    gap: 30px;
    padding: 0 20px 30px;
    flex-wrap: wrap;
}

/* BOXES */
.footer-box {
    flex: 1;
    min-width: 250px;
}

.footer-box h3,
.footer-box h4 {
    color: #D4AF37;
    margin-bottom: 10px;
    font-family: 'Playfair Display', serif;
}

.footer-box p,
.footer-box a {
    font-size: 0.95rem;
    color: #fff;
    text-decoration: none;
}

.footer-box ul {
    list-style: none;
    padding: 0;
}

.footer-box ul li {
    margin-bottom: 8px;
}

.footer-box ul li a:hover {
    color: #D4AF37;
}

/* SMALL TEXT */
.small {
    font-size: 0.85rem;
    opacity: 0.8;
}

/* BOTTOM BAR */
.footer-bottom {
    text-align: center;
    padding: 15px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 0.85rem;
}

/* =========================
   CHATBOT BUTTON
========================= */
.chatbot-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: #D4AF37;
    color: #5D0011;
    font-size: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, background 0.3s ease;
    z-index: 9999;
    animation: floatChat 2s infinite ease-in-out;
}

.chatbot-btn:hover {
    transform: scale(1.1);
    background: #fff;
}

/* FLOAT ANIMATION */
@keyframes floatChat {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0px); }
}

/* =========================
   MOBILE
========================= */
@media (max-width: 768px) {

    .footer-container {
        flex-direction: column;
        text-align: center;
    }

    .footer-box {
        margin-bottom: 20px;
    }

    .chatbot-btn {
        width: 55px;
        height: 55px;
        font-size: 24px;
    }
}

/* =========================
   WHATSAPP BUTTON
========================= */
.whatsapp-btn {
    position: fixed;
    bottom: 90px; /* sits above chatbot button */
    right: 20px;
    width: 60px;
    height: 60px;
    background: #25D366;
    color: white;
    font-size: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    z-index: 9999;
    animation: floatWhatsApp 2s infinite ease-in-out;
    transition: transform 0.3s ease;
}

.whatsapp-btn:hover {
    transform: scale(1.1);
}

/* FLOAT ANIMATION */
@keyframes floatWhatsApp {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0px); }
}

/* MOBILE ADJUSTMENT */
@media (max-width: 768px) {
    .whatsapp-btn {
        width: 55px;
        height: 55px;
        font-size: 26px;
        bottom: 85px;
    }
}

.chat-panel{
    position:fixed;
    bottom:90px;
    right:20px;
    width:320px;
    height:420px;
    background:white;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
    display:none;
    flex-direction:column;
    overflow:hidden;
    z-index:99999;
}

.chat-header{
    background:#5D0011;
    color:white;
    padding:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-weight:bold;
}

.chat-body{
    flex:1;
    padding:10px;
    overflow-y:auto;
    font-size:14px;
}

.chat-input{
    display:flex;
    border-top:1px solid #ddd;
}

.chat-input input{
    flex:1;
    padding:10px;
    border:none;
    outline:none;
}

.chat-input button{
    background:#5D0011;
    color:white;
    border:none;
    padding:10px 15px;
    cursor:pointer;
}

.msg-user{
    text-align:right;
    margin:5px 0;
}

.msg-bot{
    text-align:left;
    margin:5px 0;
}
</style>