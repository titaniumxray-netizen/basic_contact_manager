<?php
require 'config.php';

$id = $_GET['id'] ?? null;
if ($id == null) {
    header('location: index.php?success=failed');
    exit;
}
$contact = new NoteFunction($pdo);
if (!$contact-load($id)) {
    header('location: index.php?success=failed');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .contact-card h3 {
            color: #007bff;
            margin-bottom: 10px;
        }
        .contact-card p {
            margin: 8px 0;
            color: #555;
        }
        .contact-card i {
            display: inline-block;
            width: 25px;
            color: #007bff;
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

    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Contact Edit Page</h1>
        <div class="contact-card">
        <form id="contactForm" action="update.php" method="post">
            <!-- Full Name (required) -->
                <div class="input-group">
                    <label><span class="icon-em">🪪</span>Contact_id<span class="required-star">*</span></label>
                    <input type="hidden" id="fullName" name="id" placeholder="Id of the contact" value="<?php echo htmlspecialchars($contact->getId()); ?>" autocomplete="name" required>
                    <div class="helper-text">official ID</div>
                </div>
            <div class="input-group">
                <label><span class="icon-em">👤</span> Full legal name <span class="required-star">*</span></label>
                <input type="text" id="fullName" name="fullName" placeholder="e.g., Alexandra M. Rivera" value="<?php echo htmlspecialchars($contact->getName()); ?>" autocomplete="name" required>
                <div class="helper-text">As shown on official ID</div>
            </div>

            <!-- Email + Phone double grid -->
            <div class="double-group">
                <div class="input-group">
                    <label><span class="icon-em">📧</span> Email address <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" placeholder="hello@domain.com" value= "<?php echo htmlspecialchars($contact->getEmail()); ?>" autocomplete="email" required>
                </div>
                <div class="input-group">
                    <label><span class="icon-em">📞</span> Phone number <span class="required-star">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-9999" value="<?php echo htmlspecialchars($contact->getPhone()); ?>" autocomplete="tel" required>
                    <div class="helper-text">Include country code</div>
                </div>
            </div>

            <!-- Address: full street / postal -->
            <div class="input-group">
                <label><span class="icon-em">🏠</span> Complete address <span class="required-star">*</span></label>
                <textarea id="address" name="address"  placeholder="Street address, city, state, ZIP / postal code&#10;Example: 123 Business Blvd, Suite 400, Austin, TX 78701" required>
                    <?php echo htmlspecialchars($contact->getAddress()); ?>
                </textarea>
            </div>

            <!-- action row: submit & reset -->
            <div class="action-buttons">
                <button type="button" class="btn btn-secondary" id="clearBtn">⟳ Clear all fields</button>
                <button type="submit" class="btn btn-primary">✓ Submit details</button>
            </div>
        </form>
        </div>
    </div>
    <script>
        (function (){
            // DOM elements
             const form = document.getElementById('contactForm');
        const fullNameInput = document.getElementById('fullName');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const addressTextarea = document.getElementById('address');
        const clearBtn = document.getElementById('clearBtn');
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
         form.addEventListener('submit', handleSubmit);
        
        clearBtn.addEventListener('click', () => {
            resetAllFields();
            setStatusMessage('All fields have been cleared.', false);
            // also remove any error borders
            [fullNameInput, emailInput, phoneInput, addressTextarea].forEach(f => f.style.borderColor = '');
        });
        }
        )
    </script>
</body>
</html>