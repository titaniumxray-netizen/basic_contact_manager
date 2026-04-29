<?php
require 'config.php';

$error = isset($_GET['error']) ? $_GET['error'] : null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Elite Contact Hub | Professional Data Collection Form</title>
    <!-- 
        Professional Boilerplate Template: Contact Information Collector
        Fields: Full Name, Email Address, Phone Number, Physical/Postal Address
        Inline HTML/CSS + Smooth UI, Validation, & Modern Glassmorphism Aesthetic
    -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #e9f0fc 0%, #d9e4f5 100%);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            line-height: 1.4;
        }

        /* main card container */
        .form-container {
            max-width: 720px;
            width: 100%;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(0px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25), 0 8px 18px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        /* header section */
        .form-header {
            background: #0b2b44;
            padding: 2rem 2rem 1.8rem 2rem;
            color: white;
            text-align: center;
        }

        .form-header h1 {
            font-size: 1.9rem;
            font-weight: 600;
            letter-spacing: -0.3px;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            font-size: 1rem;
            opacity: 0.85;
            font-weight: 400;
            max-width: 85%;
            margin: 0 auto;
        }

        /* body form */
        .form-body {
            padding: 2rem 2rem 2rem 2rem;
        }

        /* form field groups */
        .input-group {
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #1e3a5f;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .input-group label i {
            font-style: normal;
            font-weight: 500;
            font-size: 1.1rem;
        }

        .required-star {
            color: #d14545;
            font-size: 1rem;
            margin-left: 0.2rem;
        }

        input, textarea {
            width: 100%;
            padding: 0.9rem 1rem;
            font-size: 1rem;
            font-family: inherit;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            transition: all 0.2s ease;
            outline: none;
            color: #0a2540;
            font-weight: 500;
        }

        input:focus, textarea:focus {
            border-color: #2c7da0;
            box-shadow: 0 0 0 3px rgba(44, 125, 160, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 85px;
        }

        /* two columns for name & email? but we keep it clean: full width fields but with subtle layout */
        .double-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
        }

        /* phone & extra */
        .helper-text {
            font-size: 0.7rem;
            color: #5f6c7a;
            margin-top: 0.4rem;
            margin-left: 0.3rem;
        }

        /* action buttons */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            border: none;
            font-weight: 600;
            padding: 0.85rem 1.8rem;
            border-radius: 2rem;
            font-size: 0.95rem;
            cursor: pointer;
            transition: transform 0.1s ease, background 0.2s;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-primary {
            background: #0f4c5f;
            color: white;
            box-shadow: 0 4px 8px rgba(15, 76, 95, 0.2);
        }

        .btn-primary:hover {
            background: #0a3a48;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #eef2f6;
            color: #2c3e50;
            border: 1px solid #cddae9;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-1px);
        }

        /* message & response */
        .status-message {
            margin-top: 1.5rem;
            background: #f0f9f4;
            border-left: 5px solid #2e7d64;
            padding: 1rem;
            border-radius: 1rem;
            font-size: 0.9rem;
            color: #155b4a;
            font-weight: 500;
            transition: all 0.2s;
        }
        /* error state for status message for php code */
        .status-message-error {
            background: #fee9e6;
            border-left-color: #c2412c;
            color: #a12a1a;
        }

        .status-message.error {
            background: #fee9e6;
            border-left-color: #c2412c;
            color: #a12a1a;
        }

        .status-message.hidden {
            display: none;
        }

        /* small utility */
        hr {
            margin: 1rem 0;
            border: 0;
            height: 1px;
            background: linear-gradient(to right, #e0e7f0, transparent);
        }

        /* preview data section (optional professional touch) */
        .data-preview {
            background: #f8fafd;
            border-radius: 1.25rem;
            padding: 1rem 1.2rem;
            margin-top: 1rem;
            font-size: 0.85rem;
            border: 1px solid #e9edf2;
        }

        .data-preview h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #597a9b;
            letter-spacing: 0.8px;
            margin-bottom: 0.75rem;
        }

        .preview-content {
            font-family: 'SF Mono', monospace;
            font-size: 0.8rem;
            color: #1a2c3e;
            word-break: break-word;
            white-space: pre-wrap;
        }

        @media (max-width: 560px) {
            .form-body {
                padding: 1.5rem;
            }
            .double-group {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
            .btn {
                justify-content: center;
            }
            .form-header h1 {
                font-size: 1.5rem;
            }
        }

        /* subtle icons via pseudo-elements? using unicode & emoji fallback */
        .icon-em {
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h1>✧ Client Registry ✧</h1>
        <p>Professional contact & location details — all fields are secured and validated.</p>
        <?php if ($error):?>
            <p class = "status-message-error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif ;?>
    </div>
    <div class="form-body">
        <form id="contactForm" action="add.php" method="post">
            <!-- Full Name (required) -->
            <div class="input-group">
                <label><span class="icon-em">👤</span> Full legal name <span class="required-star">*</span></label>
                <input type="text" id="fullName" name="fullName" placeholder="e.g., Alexandra M. Rivera" autocomplete="name" required>
                <div class="helper-text">As shown on official ID</div>
            </div>

            <!-- Email + Phone double grid -->
            <div class="double-group">
                <div class="input-group">
                    <label><span class="icon-em">📧</span> Email address <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" placeholder="hello@domain.com" autocomplete="email" required>
                </div>
                <div class="input-group">
                    <label><span class="icon-em">📞</span> Phone number <span class="required-star">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-9999" autocomplete="tel" required>
                    <div class="helper-text">Include country code</div>
                </div>
            </div>

            <!-- Address: full street / postal -->
            <div class="input-group">
                <label><span class="icon-em">🏠</span> Complete address <span class="required-star">*</span></label>
                <textarea id="address" name="address" placeholder="Street address, city, state, ZIP / postal code&#10;Example: 123 Business Blvd, Suite 400, Austin, TX 78701" required></textarea>
            </div>

            <!-- action row: submit & reset -->
            <div class="action-buttons">
                <button type="button" class="btn btn-secondary" id="clearBtn">⟳ Clear all fields</button>
                <button type="submit" class="btn btn-primary">✓ Submit details</button>
            </div>
        </form>

        <!-- Dynamic status message (success / error) -->
        <div id="statusMsg" class="status-message hidden"></div>

        <!-- Optional: live preview for professional transparency -->
        <div class="data-preview">
            <h4>📋 Collected information preview</h4>
            <div id="livePreview" class="preview-content">— waiting for input —</div>
        </div>
    </div>
</div>

<script>
    (function() {
        // DOM elements
        const form = document.getElementById('contactForm');
        const fullNameInput = document.getElementById('fullName');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const addressTextarea = document.getElementById('address');
        const statusDiv = document.getElementById('statusMsg');
        const clearBtn = document.getElementById('clearBtn');
        const previewContainer = document.getElementById('livePreview');

        // Helper: show status message (auto-hide after 5s on success/error but keep until next action)
        let statusTimeout = null;
        function setStatusMessage(message, isError = false) {
            if (statusTimeout) clearTimeout(statusTimeout);
            statusDiv.classList.remove('hidden', 'error');
            statusDiv.textContent = message;
            if (isError) {
                statusDiv.classList.add('error');
            } else {
                statusDiv.classList.remove('error');
            }
            // Auto hide after 5 seconds, but keep success visible a bit longer
            statusTimeout = setTimeout(() => {
                if (statusDiv) statusDiv.classList.add('hidden');
            }, 5000);
        }

        // Clear all fields and reset preview + status
        function resetAllFields() {
            fullNameInput.value = '';
            emailInput.value = '';
            phoneInput.value = '';
            addressTextarea.value = '';
            updatePreview();
            if (statusTimeout) clearTimeout(statusTimeout);
            statusDiv.classList.add('hidden');
            // remove any custom validation styling
            [fullNameInput, emailInput, phoneInput, addressTextarea].forEach(field => {
                field.style.borderColor = '';
            });
        }

        // Real-time preview update: show current entered data
        function updatePreview() {
            const nameRaw = fullNameInput.value.trim() || '[not provided]';
            const emailRaw = emailInput.value.trim() || '[not provided]';
            const phoneRaw = phoneInput.value.trim() || '[not provided]';
            const addressRaw = addressTextarea.value.trim() || '[not provided]';
            
            previewContainer.innerHTML = `
                <strong>📛 Name:</strong> ${escapeHtml(nameRaw)}<br>
                <strong>✉️ Email:</strong> ${escapeHtml(emailRaw)}<br>
                <strong>📱 Phone:</strong> ${escapeHtml(phoneRaw)}<br>
                <strong>📍 Address:</strong> ${escapeHtml(addressRaw)}
            `;
        }

        // simple XSS protection
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            }).replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
                return c;
            });
        }

        // Validation: Email regex (professional)
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Phone validation: international flexible but at least 7 digits and no empty
        function isValidPhone(phone) {
            const cleaned = phone.replace(/[\s\(\)\+\.\-]/g, '');
            // must contain at least 7 digits and max 15 (reasonable)
            if (cleaned.length < 7 || cleaned.length > 15) return false;
            return /^[0-9]+$/.test(cleaned);
        }

        // check all required fields and show errors accordingly
        function validateForm() {
            let isValid = true;
            const nameVal = fullNameInput.value.trim();
            const emailVal = emailInput.value.trim();
            const phoneVal = phoneInput.value.trim();
            const addressVal = addressTextarea.value.trim();

            // Reset border colors
            [fullNameInput, emailInput, phoneInput, addressTextarea].forEach(f => f.style.borderColor = '');

            if (nameVal === '') {
                fullNameInput.style.borderColor = '#d14545';
                setStatusMessage('❌ Full name is required.', true);
                isValid = false;
            } 
            else if (emailVal === '') {
                emailInput.style.borderColor = '#d14545';
                setStatusMessage('❌ Email address is required.', true);
                isValid = false;
            }
            else if (!isValidEmail(emailVal)) {
                emailInput.style.borderColor = '#d14545';
                setStatusMessage('⚠️ Please enter a valid email (e.g., name@domain.com).', true);
                isValid = false;
            }
            else if (phoneVal === '') {
                phoneInput.style.borderColor = '#d14545';
                setStatusMessage('❌ Phone number is required.', true);
                isValid = false;
            }
            else if (!isValidPhone(phoneVal)) {
                phoneInput.style.borderColor = '#d14545';
                setStatusMessage('📞 Phone number must contain at least 7 digits (allow +, spaces, dashes).', true);
                isValid = false;
            }
            else if (addressVal === '') {
                addressTextarea.style.borderColor = '#d14545';
                setStatusMessage('🏢 Address cannot be empty. Please provide full location.', true);
                isValid = false;
            }
            
            return isValid;
        }

        // Collect data object
        function collectFormData() {
            return {
                fullName: fullNameInput.value.trim(),
                email: emailInput.value.trim(),
                phone: phoneInput.value.trim(),
                address: addressTextarea.value.trim(),
                submittedAt: new Date().toLocaleString()
            };
        }

        // Professional submission handler (console & UI feedback)
        function handleSubmit(event) {
            event.preventDefault();   // prevent page reload
            
            if (!validateForm()) {
                // error message already set inside validateForm
                return false;
            }
            
            const formData = collectFormData();
            
            // Simulate a secure data capture (professional boilerplate)
            // Here you can replace with AJAX/fetch to an endpoint.
            console.log('[EliteCollect] Form Data Submitted:', formData);
            
            // Display success message with pretty summary
            setStatusMessage(`✅ Success! Data recorded for ${formData.fullName}. A confirmation will be sent to ${formData.email}.`, false);
            
            // optional: reset borders
            [fullNameInput, emailInput, phoneInput, addressTextarea].forEach(f => f.style.borderColor = '');
            
            // (Optional) you could also clear fields after submit? but in professional use, we keep data or offer clear.
            // We do NOT auto-clear by default so user can review. But we keep as-is for editing.
            // Provide subtle feedback with preview updated anyway.
            updatePreview();
            
            // If you wish to reset after submission (optional) uncomment next line, but better leave data for user reference.
            // However for demo, we keep data visible.
            // For a real collector, you may send to server and optionally reset.
            // We'll add a note that user can clear manually via clear button.
            
            return true;
        }

        // Event listeners
        form.addEventListener('submit', handleSubmit);
        
        clearBtn.addEventListener('click', () => {
            resetAllFields();
            setStatusMessage('All fields have been cleared.', false);
            // also remove any error borders
            [fullNameInput, emailInput, phoneInput, addressTextarea].forEach(f => f.style.borderColor = '');
        });
        
        // Update preview on any input change
        const allFields = [fullNameInput, emailInput, phoneInput, addressTextarea];
        allFields.forEach(field => {
            field.addEventListener('input', function() {
                updatePreview();
                // if user starts typing, clear temporary error border for that field
                this.style.borderColor = '';
                // also hide status message if visible but not mandatory, but we keep UX clean
                if (!statusDiv.classList.contains('hidden') && statusDiv.classList.contains('error')) {
                    // but not automatically hide all, just let timeout handle
                }
            });
            field.addEventListener('blur', function() {
                // optional: extra realtime validation hint
                if (this.id === 'email' && this.value.trim() !== '' && !isValidEmail(this.value.trim())) {
                    this.style.borderColor = '#f4a261';
                    setStatusMessage('✉️ Email format looks unusual, double-check.', true);
                } else if (this.id === 'phone' && this.value.trim() !== '' && !isValidPhone(this.value.trim())) {
                    this.style.borderColor = '#f4a261';
                    setStatusMessage('📞 Phone number should contain at least 7 digits.', true);
                } else if (this.style.borderColor === '#f4a261') {
                    this.style.borderColor = '';
                }
            });
        });
        
        // initial preview update
        updatePreview();
        
        // Optional: ensure address textarea placeholder expands readability
        // additional accessibility
        const style = document.createElement('style');
        style.textContent = `input:invalid, textarea:invalid { box-shadow: none; }`;
        document.head.appendChild(style);
    })();
</script>
</body>
</html>