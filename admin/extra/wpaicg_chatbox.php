<?php
$wpaicg_ai_thinking = get_option('_wpaicg_ai_thinking','');
$wpaicg_you = get_option('_wpaicg_chatbox_you','');
$wpaicg_typing_placeholder = get_option('_wpaicg_typing_placeholder','');
$wpaicg_welcome_message = get_option('_wpaicg_chatbox_welcome_message','');
$wpaicg_ai_name = get_option('_wpaicg_chatbox_ai_name','');
$wpaicg_ai_name = !empty($wpaicg_ai_name) ? $wpaicg_ai_name : 'AI';
$wpaicg_ai_thinking = !empty($wpaicg_ai_thinking) ? $wpaicg_ai_thinking : 'AI thinking';
$wpaicg_you = !empty($wpaicg_you) ? $wpaicg_you : 'You';
$wpaicg_typing_placeholder = !empty($wpaicg_typing_placeholder) ? $wpaicg_typing_placeholder : 'Type a message';
$wpaicg_welcome_message = !empty($wpaicg_welcome_message) ? $wpaicg_welcome_message : 'Hello human, I am a GPT3 powered AI chat bot. Ask me anything!';
?>
<style>
    #wpaicg-chatbox{
        width: 600px;
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
        overflow: hidden;
    }
    #wpaicg-chatbox-content{
        position: relative;
    }
    #wpaicg-chatbox-content ul{
        height: 400px;
        margin: 0;
        padding: 10px;
        overflow-y: auto;
        background: #222;
    }
    #wpaicg-chatbox-content ul li{
        color: #90EE90;
        display: flex;
        margin-bottom: 10px;
    }
    #wpaicg-chatbox-content ul li strong{
        font-weight: bold;
        margin-right: 5px;
    }
    #wpaicg-bot-thinking{
        position: absolute;
        bottom: 0;
        font-size: 11px;
        color: #90EE90;
        padding: 2px 6px;
        display: none;
    }
    .wpaicg-chat-message{
        color: #90EE90;
        text-align: justify;
    }
    .wpaicg-jumping-dots span {
        position: relative;
        bottom: 0px;
        -webkit-animation: wpaicg-jump 1500ms infinite;
        animation: wpaicg-jump 2s infinite;
    }
    .wpaicg-jumping-dots .wpaicg-dot-1{
        -webkit-animation-delay: 200ms;
        animation-delay: 200ms;
    }
    .wpaicg-jumping-dots .wpaicg-dot-2{
        -webkit-animation-delay: 400ms;
        animation-delay: 400ms;
    }
    .wpaicg-jumping-dots .wpaicg-dot-3{
        -webkit-animation-delay: 600ms;
        animation-delay: 600ms;
    }
    #wpaicg-chatbox-send{
        display: flex;
        align-items: center;
        color: #fff;
        padding: 2px 3px;
        cursor: pointer;
    }
    #wpaicg-chatbox-type{
        display: flex;
        align-items: center;
        padding: 5px;
        background: #141414;
        border-top: 1px solid #3e3e3e;
        border-bottom-left-radius: 5px;
        border-bottom-right-radius: 5px;
    }
    input#wpaicg-chatbox-typing{
        flex: 1;
        border: 1px solid #ccc;
        border-radius: 3px;
        background: #fff;
        padding: 0 8px;
        min-height: 30px;
        line-height: 2;
        box-shadow: 0 0 0 transparent;
        color: #2c3338;
        margin: 0;
    }
    #wpaicg-chatbox-send svg{
        width: 30px;
        height: 30px;
        fill: currentColor;
        stroke: currentColor;
    }
    .wpaicg-chat-message-error{
        color: #f00;
    }

    @-webkit-keyframes wpaicg-jump {
        0%   {bottom: 0px;}
        20%  {bottom: 5px;}
        40%  {bottom: 0px;}
    }

    @keyframes wpaicg-jump {
        0%   {bottom: 0px;}
        20%  {bottom: 5px;}
        40%  {bottom: 0px;}
    }
    @media (max-width: 599px){
        #wpaicg-chatbox{
            width: 100%;
        }
    }
</style>
<div id="wpaicg-chatbox">
    <div id="wpaicg-chatbox-content">
        <ul id="wpaicg-chatbox-messages">
            <li>
                <strong><?php echo esc_html($wpaicg_ai_name)?>:</strong>
                <div class="wpaicg-chat-message">
                    <?php echo esc_html($wpaicg_welcome_message)?>
                </div>
            </li>
        </ul>
        <span id="wpaicg-bot-thinking"><?php echo esc_html($wpaicg_ai_thinking)?>&nbsp;<span class="wpaicg-jumping-dots"><span class="wpaicg-dot-1">.</span><span class="wpaicg-dot-2">.</span><span class="wpaicg-dot-3">.</span></span></span>
    </div>
    <div id="wpaicg-chatbox-type">
        <input type="text" id="wpaicg-chatbox-typing" placeholder="<?php echo esc_html($wpaicg_typing_placeholder)?>">
        <span id="wpaicg-chatbox-send">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5004 11.9998H5.00043M4.91577 12.2913L2.58085 19.266C2.39742 19.8139 2.3057 20.0879 2.37152 20.2566C2.42868 20.4031 2.55144 20.5142 2.70292 20.5565C2.87736 20.6052 3.14083 20.4866 3.66776 20.2495L20.3792 12.7293C20.8936 12.4979 21.1507 12.3822 21.2302 12.2214C21.2993 12.0817 21.2993 11.9179 21.2302 11.7782C21.1507 11.6174 20.8936 11.5017 20.3792 11.2703L3.66193 3.74751C3.13659 3.51111 2.87392 3.39291 2.69966 3.4414C2.54832 3.48351 2.42556 3.59429 2.36821 3.74054C2.30216 3.90893 2.3929 4.18231 2.57437 4.72906L4.91642 11.7853C4.94759 11.8792 4.96317 11.9262 4.96933 11.9742C4.97479 12.0168 4.97473 12.0599 4.96916 12.1025C4.96289 12.1506 4.94718 12.1975 4.91577 12.2913Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
    </div>
</div>
<script>
    var wpaicg_you = '<?php echo esc_html($wpaicg_you)?>';
    var wpaicg_ai_name = '<?php echo esc_html($wpaicg_ai_name)?>';
    var wpaicg_ai_thinking = document.getElementById('wpaicg-bot-thinking');
    var wpaicg_messages_box = document.getElementById('wpaicg-chatbox-messages');
    var wpaicg_typing_message = document.getElementById('wpaicg-chatbox-typing');
    var wpaicg_chatbox_send = document.getElementById('wpaicg-chatbox-send');
    var wpaicg_nonce = '<?php echo esc_html(wp_create_nonce( 'wpaicg-chatbox' ))?>';
    function wpaicgescapeHtml(unsafe)
    {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    function wpaicgSendingMessage(){
        var wpaicg_question = wpaicgescapeHtml(wpaicg_typing_message.value);
        if(wpaicg_question !== ''){
            wpaicg_ai_thinking.style.display = 'block';
            var wpaicg_message = '<li><strong>'+wpaicg_you+':</strong><div class="wpaicg-chat-message">'+wpaicg_question+'</div></li>';
            wpaicg_messages_box.innerHTML += wpaicg_message;
            wpaicg_messages_box.scrollTop = wpaicg_messages_box.scrollHeight;
            const xhttp = new XMLHttpRequest();
            xhttp.open('POST', '<?php echo admin_url('admin-ajax.php')?>');
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send('action=wpaicg_chatbox_message&_wpnonce='+wpaicg_nonce+'&message='+wpaicg_question);
            xhttp.onreadystatechange = function(oEvent) {
                if (xhttp.readyState === 4) {
                    var wpaicg_message = '';
                    var wpaicg_response_text = '';
                    var wpaicg_randomnum = Math.floor((Math.random() * 100000) + 1);
                    if (xhttp.status === 200) {
                        var wpaicg_response = this.responseText;
                        if (wpaicg_response !== '') {
                            wpaicg_response = JSON.parse(wpaicg_response);
                            wpaicg_ai_thinking.style.display = 'none'
                            if (wpaicg_response.status === 'success') {
                                wpaicg_response_text = wpaicg_response.data;
                                wpaicg_message = '<li><strong>'+wpaicg_ai_name+':</strong><div class="wpaicg-chat-message" id="wpaicg-chat-message-'+wpaicg_randomnum+'"></div></li>';
                            } else {
                                wpaicg_response_text = wpaicg_response.msg;
                                wpaicg_message = '<li><strong>'+wpaicg_ai_name+':</strong><div class="wpaicg-chat-message wpaicg-chat-message-error" id="wpaicg-chat-message-'+wpaicg_randomnum+'"></div></li>';
                            }
                        }
                    }
                    else{
                        wpaicg_message = '<li><strong>'+wpaicg_ai_name+':</strong><div class="wpaicg-chat-message wpaicg-chat-message-error" id="wpaicg-chat-message-'+wpaicg_randomnum+'"></div></li>';
                        wpaicg_response_text = 'Something went wrong';
                    }
                    if(wpaicg_response_text !== '' && wpaicg_message !== ''){
                        wpaicg_messages_box.innerHTML += wpaicg_message;
                        var wpaicg_current_message = document.getElementById('wpaicg-chat-message-'+wpaicg_randomnum);
                        var i = 0;
                        var wpaicg_speed = 20;
                        function wpaicg_typeWriter() {
                            if (i < wpaicg_response_text.length) {
                                wpaicg_current_message.innerHTML += wpaicg_response_text.charAt(i);
                                i++;
                                setTimeout(wpaicg_typeWriter, wpaicg_speed);
                                wpaicg_messages_box.scrollTop = wpaicg_messages_box.scrollHeight;
                            }
                        }
                        wpaicg_typeWriter();
                    }
                }
            }
        }
        wpaicg_typing_message.value = '';
    }
    wpaicg_chatbox_send.addEventListener('click', (event) => {
        wpaicgSendingMessage();
    })
    wpaicg_typing_message.addEventListener('keyup', (event) =>{
        if (event.which === 13 || event.keyCode === 13) {
            wpaicgSendingMessage();
        }
    })
</script>
