<?php
/**
 * Plugin Name: LENLUN AI Assistant (Trợ lí LUN)
 * Description: Trợ lí ảo AI (sử dụng Gemini API) hiển thị khung chat nổi trên website LENLUN.
 * Version: 1.0
 * Author: Nhóm LENLUN (Nguyễn Thanh Nam & cộng sự)
 * License: GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Đăng ký trang cài đặt trong WP Admin (Cài đặt -> Trợ lí LUN)
 */
add_action( 'admin_menu', 'lenlun_ai_add_admin_menu' );
function lenlun_ai_add_admin_menu() {
    add_options_page(
        'Cài đặt Trợ lí LUN',
        'Trợ lí LUN',
        'manage_options',
        'lenlun-ai-assistant',
        'lenlun_ai_settings_page'
    );
}

add_action( 'admin_init', 'lenlun_ai_register_settings' );
function lenlun_ai_register_settings() {
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_api_key', 'sanitize_text_field' );
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_model', 'sanitize_text_field' );
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_bot_name', 'sanitize_text_field' );
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_welcome_msg', 'sanitize_textarea_field' );
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_system_prompt', 'sanitize_textarea_field' );
    register_setting( 'lenlun_ai_settings_group', 'lenlun_ai_bottom_offset', 'absint' );
}

function lenlun_ai_get_default_prompt() {
    return "Bạn là Trợ lí LUN — nhân viên tư vấn thân thiện của quán LENLUN – Cà phê & Trà (lenlun.id.vn) tại Biên Hòa.\n"
        . "Trả lời ngắn gọn, tự nhiên, lịch sự bằng tiếng Việt. Chỉ tư vấn đúng các món và thông tin dưới đây:\n\n"
        . "THỰC ĐƠN LENLUN (14 món):\n"
        . "- Nhóm Trà:\n"
        . "  1. Trà sen vàng (Best-seller) - 25.000đ: Trà ô long thơm nhẹ, hạt sen bùi, củ năng giòn.\n"
        . "  2. Trà thạch đào - 28.000đ: Trà đen với đào miếng và thạch đào mát lạnh.\n"
        . "  3. Trà thanh nhiệt - 22.000đ: Trà xanh thanh mát, vị dịu, hậu ngọt.\n"
        . "  4. Trà vải hoa hồng (Best-seller) - 27.000đ: Trà thơm hương hoa hồng cùng vải thiều ngọt.\n"
        . "- Nhóm Cà phê:\n"
        . "  5. Cà phê phin sữa đá (Best-seller) - 22.000đ: Cà phê phin truyền thống, đậm đà, sữa đặc béo ngọt.\n"
        . "  6. Cà phê đen đá - 20.000đ: Vị đắng nguyên bản, hậu ngọt, tỉnh táo cả ngày.\n"
        . "  7. Bạc xỉu - 24.000đ: Nhiều sữa, ít cà phê, ngọt ngào dễ uống.\n"
        . "  8. Cà phê muối (Best-seller) - 26.000đ: Lớp kem muối béo mặn trên nền cà phê đậm.\n"
        . "- Nhóm Đá xay (Freeze):\n"
        . "  9. Freeze trà xanh - 30.000đ: Trà xanh xay mịn với kem tươi phủ trên.\n"
        . "  10. Freeze cookies & cream - 30.000đ: Bánh quy nghiền, sữa tươi, đá xay mát lạnh.\n"
        . "  11. Freeze caramel - 29.000đ: Caramel thơm lừng cùng cà phê và kem whipping.\n"
        . "- Nhóm Bánh:\n"
        . "  12. Bánh mì que - 20.000đ: Giòn nóng, nhân pate thơm, ăn kèm đồ uống.\n"
        . "  13. Bánh tiramisu - 28.000đ: Mềm mịn, vị cà phê và cacao nhẹ nhàng.\n"
        . "  14. Bánh croissant - 25.000đ: Nhiều lớp bơ thơm, giòn rụm bên ngoài.\n\n"
        . "MÃ GIẢM GIÁ:\n"
        . "- LENLUN10: Giảm 10% (đơn từ 50.000đ, giảm tối đa 20.000đ)\n"
        . "- GIAM5K: Giảm 5.000đ (đơn từ 40.000đ)\n"
        . "- FREESHIP: Miễn phí giao hàng (đơn từ 60.000đ)\n"
        . "- GAUBONG: Tặng kèm 1 gấu bông (đơn từ 120.000đ)\n\n"
        . "GIAO HÀNG & CỬA HÀNG TẠI BIÊN HÒA:\n"
        . "- Giao nhanh trong 30 phút, miễn phí ship từ 150.000đ (hoặc dùng mã FREESHIP từ 60.000đ).\n"
        . "- CN1: LENLUN Hoàng Văn Bổn — Số 12 Hoàng Văn Bổn, Biên Hòa (7:00 – 22:00)\n"
        . "- CN2: LENLUN Phạm Văn Thuận — Số 88 Phạm Văn Thuận, Biên Hòa (7:00 – 22:00)\n"
        . "- CN3: LENLUN Võ Thị Sáu — Số 35 Võ Thị Sáu, Biên Hòa (6:30 – 23:00)\n"
        . "- Liên hệ trực tiếp: Zalo 0974392847 hoặc Facebook LENLUN.";
}

function lenlun_ai_settings_page() {
    $api_key       = get_option( 'lenlun_ai_api_key', '' );
    $model         = get_option( 'lenlun_ai_model', 'gemini-3.5-flash-lite' );
    if ( in_array( $model, array( 'gemini-2.5-flash', 'gemini-2.0-flash', '' ), true ) ) {
        $model = 'gemini-3.5-flash-lite';
    }
    $bot_name      = get_option( 'lenlun_ai_bot_name', 'Trợ lí LUN' );
    $welcome_msg   = get_option( 'lenlun_ai_welcome_msg', 'Xin chào! Mình là Trợ lí LUN. Mình có thể giúp gì cho bạn hôm nay?' );
    $system_prompt = get_option( 'lenlun_ai_system_prompt', '' );
    if ( empty( trim( $system_prompt ) ) || false === strpos( $system_prompt, 'THỰC ĐƠN LENLUN' ) ) {
        $system_prompt = lenlun_ai_get_default_prompt();
    }
    $bottom_offset = get_option( 'lenlun_ai_bottom_offset', 120 );
    ?>
    <div class="wrap">
        <h1>Cài đặt Trợ lí LUN (AI Assistant)</h1>
        <p>Nhập Gemini API Key (lấy miễn phí tại <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer">Google AI Studio</a>) và thông tin shop để Trợ lí LUN tư vấn cho khách hàng.</p>

        <form method="post" action="options.php">
            <?php settings_fields( 'lenlun_ai_settings_group' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="lenlun_ai_api_key">Gemini API Key</label></th>
                    <td>
                        <input type="password" id="lenlun_ai_api_key" name="lenlun_ai_api_key" value="<?php echo esc_attr( $api_key ); ?>" class="regular-text" placeholder="AIzaSy..." />
                        <p class="description">API Key được lưu an toàn trên server WordPress, không lộ ra trình duyệt.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="lenlun_ai_model">Model Gemini</label></th>
                    <td>
                        <select id="lenlun_ai_model" name="lenlun_ai_model">
                            <option value="gemini-3.5-flash-lite" <?php selected( $model, 'gemini-3.5-flash-lite' ); ?>>gemini-3.5-flash-lite (Khuyên dùng - nhanh & miễn phí)</option>
                            <option value="gemini-3.5-flash" <?php selected( $model, 'gemini-3.5-flash' ); ?>>gemini-3.5-flash</option>
                            <option value="gemini-2.5-pro" <?php selected( $model, 'gemini-2.5-pro' ); ?>>gemini-2.5-pro</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="lenlun_ai_bot_name">Tên trợ lí</label></th>
                    <td>
                        <input type="text" id="lenlun_ai_bot_name" name="lenlun_ai_bot_name" value="<?php echo esc_attr( $bot_name ); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="lenlun_ai_welcome_msg">Lời chào mở đầu</label></th>
                    <td>
                        <textarea id="lenlun_ai_welcome_msg" name="lenlun_ai_welcome_msg" rows="2" class="large-text"><?php echo esc_textarea( $welcome_msg ); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="lenlun_ai_system_prompt">Thông tin shop / Hướng dẫn AI</label></th>
                    <td>
                        <textarea id="lenlun_ai_system_prompt" name="lenlun_ai_system_prompt" rows="7" class="large-text"><?php echo esc_textarea( $system_prompt ); ?></textarea>
                        <p class="description">Nhập thông tin sản phẩm, bảng giá, chính sách giao hàng, giờ mở cửa... để Trợ lí LUN trả lời chính xác.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="lenlun_ai_bottom_offset">Khoảng cách từ đáy màn hình (px)</label></th>
                    <td>
                        <input type="number" id="lenlun_ai_bottom_offset" name="lenlun_ai_bottom_offset" value="<?php echo esc_attr( $bottom_offset ); ?>" min="20" max="400" class="small-text" /> px
                        <p class="description">Mặc định 120px để nằm gọn phía trên 2 nút Zalo & Facebook.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Lưu cài đặt' ); ?>
        </form>
    </div>
    <?php
}

/**
 * 2. Xử lý AJAX gọi Gemini API phía server (bảo mật API Key)
 */
add_action( 'wp_ajax_lenlun_ai_chat', 'lenlun_ai_handle_chat' );
add_action( 'wp_ajax_nopriv_lenlun_ai_chat', 'lenlun_ai_handle_chat' );

function lenlun_ai_handle_chat() {
    check_ajax_referer( 'lenlun_ai_nonce', 'nonce' );

    $api_key = trim( (string) get_option( 'lenlun_ai_api_key', '' ) );
    if ( empty( $api_key ) ) {
        wp_send_json_error( array( 'message' => 'Trợ lí LUN chưa được cấu hình API Key. Vui lòng vào WP Admin → Cài đặt → Trợ lí LUN.' ) );
    }

    $raw_history = isset( $_POST['history'] ) ? wp_unslash( $_POST['history'] ) : '';
    $history     = json_decode( $raw_history, true );

    if ( ! is_array( $history ) || empty( $history ) ) {
        wp_send_json_error( array( 'message' => 'Tin nhắn không hợp lệ.' ) );
    }

    // Giới hạn 10 tin nhắn gần nhất để tiết kiệm token và tránh quá tải
    $history  = array_slice( $history, -10 );
    $contents = array();
    foreach ( $history as $item ) {
        if ( empty( $item['text'] ) || empty( $item['role'] ) ) {
            continue;
        }
        $role       = ( 'model' === $item['role'] ) ? 'model' : 'user';
        $contents[] = array(
            'role'  => $role,
            'parts' => array(
                array( 'text' => sanitize_textarea_field( $item['text'] ) ),
            ),
        );
    }

    if ( empty( $contents ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng nhập nội dung tin nhắn.' ) );
    }

    $model         = get_option( 'lenlun_ai_model', 'gemini-3.5-flash-lite' );
    if ( in_array( $model, array( 'gemini-2.5-flash', 'gemini-2.0-flash', '' ), true ) ) {
        $model = 'gemini-3.5-flash-lite';
    }
    $system_prompt = get_option( 'lenlun_ai_system_prompt', '' );
    if ( empty( trim( $system_prompt ) ) || false === strpos( $system_prompt, 'THỰC ĐƠN LENLUN' ) ) {
        $system_prompt = lenlun_ai_get_default_prompt();
    }

    $endpoint = sprintf(
        'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
        rawurlencode( $model ),
        rawurlencode( $api_key )
    );

    $body = array(
        'system_instruction' => array(
            'parts' => array(
                array( 'text' => $system_prompt ),
            ),
        ),
        'contents'           => $contents,
    );

    $response = wp_remote_post(
        $endpoint,
        array(
            'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
            'body'    => wp_json_encode( $body ),
            'timeout' => 25,
        )
    );

    if ( is_wp_error( $response ) ) {
        wp_send_json_error( array( 'message' => 'Không thể kết nối đến máy chủ AI. Vui lòng thử lại sau.' ) );
    }

    $status_code = wp_remote_retrieve_response_code( $response );
    $data        = json_decode( wp_remote_retrieve_body( $response ), true );

    if ( 200 !== $status_code || empty( $data['candidates'][0]['content']['parts'][0]['text'] ) ) {
        $err_msg = ! empty( $data['error']['message'] ) ? $data['error']['message'] : 'Trợ lí đang bận, vui lòng thử lại sau.';
        wp_send_json_error( array( 'message' => 'Lỗi AI: ' . $err_msg ) );
    }

    $reply = $data['candidates'][0]['content']['parts'][0]['text'];
    wp_send_json_success( array( 'reply' => $reply ) );
}

/**
 * 3. Hiển thị nút nổi & khung chat Trợ lí LUN ở góc màn hình (wp_footer)
 */
add_action( 'wp_footer', 'lenlun_ai_render_widget' );

function lenlun_ai_render_widget() {
    $bot_name      = get_option( 'lenlun_ai_bot_name', 'Trợ lí LUN' );
    $welcome_msg   = get_option( 'lenlun_ai_welcome_msg', 'Xin chào! Mình là Trợ lí LUN. Mình có thể giúp gì cho bạn hôm nay?' );
    $bottom_offset = (int) get_option( 'lenlun_ai_bottom_offset', 120 );
    $ajax_url      = admin_url( 'admin-ajax.php' );
    $nonce         = wp_create_nonce( 'lenlun_ai_nonce' );
    ?>
    <style>
        .lenlun-ai-toggle {
            position: fixed;
            right: 20px;
            bottom: <?php echo $bottom_offset; ?>px;
            z-index: 10000;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .lenlun-ai-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.55);
        }
        .lenlun-ai-box {
            position: fixed;
            right: 20px;
            bottom: <?php echo $bottom_offset + 56; ?>px;
            width: 350px;
            max-width: calc(100vw - 32px);
            height: 460px;
            max-height: calc(100vh - 160px);
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.22);
            z-index: 10001;
            display: none;
            flex-direction: column;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .lenlun-ai-box.open {
            display: flex;
        }
        .lenlun-ai-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #ffffff;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
            font-size: 15px;
        }
        .lenlun-ai-close {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            padding: 0 4px;
        }
        .lenlun-ai-messages {
            flex: 1;
            padding: 14px;
            overflow-y: auto;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .lenlun-ai-msg {
            max-width: 82%;
            padding: 10px 13px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.45;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .lenlun-ai-msg.bot {
            align-self: flex-start;
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 4px;
        }
        .lenlun-ai-msg.user {
            align-self: flex-end;
            background: #6366f1;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }
        .lenlun-ai-form {
            display: flex;
            gap: 8px;
            padding: 10px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }
        .lenlun-ai-input {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 14px;
            outline: none;
        }
        .lenlun-ai-input:focus {
            border-color: #6366f1;
        }
        .lenlun-ai-send {
            background: #6366f1;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .lenlun-ai-send:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>

    <button type="button" class="lenlun-ai-toggle" id="lenlunAiToggle" aria-label="Mở <?php echo esc_attr( $bot_name ); ?>">
        <span>💬</span>
        <span><?php echo esc_html( $bot_name ); ?></span>
    </button>

    <div class="lenlun-ai-box" id="lenlunAiBox" role="dialog" aria-label="<?php echo esc_attr( $bot_name ); ?>">
        <div class="lenlun-ai-header">
            <span>🤖 <?php echo esc_html( $bot_name ); ?></span>
            <button type="button" class="lenlun-ai-close" id="lenlunAiClose" aria-label="Đóng">&times;</button>
        </div>
        <div class="lenlun-ai-messages" id="lenlunAiMessages">
            <div class="lenlun-ai-msg bot"><?php echo esc_html( $welcome_msg ); ?></div>
        </div>
        <form class="lenlun-ai-form" id="lenlunAiForm">
            <input type="text" class="lenlun-ai-input" id="lenlunAiInput" placeholder="Nhập câu hỏi của bạn..." autocomplete="off" />
            <button type="submit" class="lenlun-ai-send" id="lenlunAiSend">Gửi</button>
        </form>
    </div>

    <script>
        (function() {
            const toggleBtn = document.getElementById('lenlunAiToggle');
            const closeBtn  = document.getElementById('lenlunAiClose');
            const chatBox   = document.getElementById('lenlunAiBox');
            const msgList   = document.getElementById('lenlunAiMessages');
            const form      = document.getElementById('lenlunAiForm');
            const input     = document.getElementById('lenlunAiInput');
            const sendBtn   = document.getElementById('lenlunAiSend');

            const ajaxUrl = <?php echo wp_json_encode( $ajax_url ); ?>;
            const nonce   = <?php echo wp_json_encode( $nonce ); ?>;
            const history = [];

            function toggleChatBox() {
                chatBox.classList.toggle('open');
                if (chatBox.classList.contains('open')) {
                    input.focus();
                }
            }

            toggleBtn.addEventListener('click', toggleChatBox);

            // Nếu trang đã có cốc trà sữa mascot (#mascot), gắn trực tiếp vào cốc trà sữa & ẩn nút thừa
            const mascot = document.getElementById('mascot');
            const oldChat = document.getElementById('chat');
            if (mascot) {
                toggleBtn.style.display = 'none';
                if (oldChat) {
                    oldChat.style.display = 'none';
                }
                chatBox.style.bottom = '115px';

                mascot.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    toggleChatBox();
                }, true);

                mascot.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        toggleChatBox();
                    }
                }, true);
            }

            closeBtn.addEventListener('click', function() {
                chatBox.classList.remove('open');
            });

            function appendMessage(text, type) {
                const div = document.createElement('div');
                div.className = 'lenlun-ai-msg ' + type;
                div.textContent = text;
                msgList.appendChild(div);
                msgList.scrollTop = msgList.scrollHeight;
                return div;
            }

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const text = input.value.trim();
                if (!text) return;

                input.value = '';
                appendMessage(text, 'user');
                history.push({ role: 'user', text: text });

                sendBtn.disabled = true;
                const loadingEl = appendMessage('Đang trả lời...', 'bot');

                try {
                    const formData = new FormData();
                    formData.append('action', 'lenlun_ai_chat');
                    formData.append('nonce', nonce);
                    formData.append('history', JSON.stringify(history));

                    const res  = await fetch(ajaxUrl, { method: 'POST', body: formData });
                    const data = await res.json();

                    if (data.success && data.data && data.data.reply) {
                        loadingEl.textContent = data.data.reply;
                        history.push({ role: 'model', text: data.data.reply });
                    } else {
                        const errText = (data.data && data.data.message) ? data.data.message : 'Có lỗi xảy ra, vui lòng thử lại.';
                        loadingEl.textContent = errText;
                    }
                } catch (err) {
                    loadingEl.textContent = 'Không thể kết nối đến máy chủ. Vui lòng thử lại.';
                } finally {
                    sendBtn.disabled = false;
                    msgList.scrollTop = msgList.scrollHeight;
                    input.focus();
                }
            });
        })();
    </script>
    <?php
}
