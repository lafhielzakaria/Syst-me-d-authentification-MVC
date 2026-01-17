<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - SecureCore</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; }
        input:focus, select:focus { outline: none; border-color: #007bff; }
        .btn { background: #007bff; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn:hover { background: #0056b3; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .link { text-align: center; margin-top: 20px; }
        .link a { color: #007bff; text-decoration: none; }
        .role-fields { display: none; }
        .role-fields.active { display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>
        <form method="POST" action="index.php?route=store">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
                <div class="error" id="emailError"></div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe *</label>
                <input type="password" id="password" name="password" required minlength="6">
                <div class="error" id="passwordError"></div>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirmer le mot de passe *</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                <div class="error" id="confirmPasswordError"></div>
            </div>

            <div class="form-group">
                <label for="role">Type de compte *</label>
                <select id="role" name="role" required>
                    <option value="">Sélectionnez un type</option>
                    <option value="candidate">Candidat</option>
                    <option value="company">Entreprise</option>
                </select>
                <div class="error" id="roleError"></div>
            </div>

            <div id="candidateFields" class="role-fields">
                <div class="form-group">
                    <label for="firstName">Prénom *</label>
                    <input type="text" id="firstName" name="firstName">
                </div>
                <div class="form-group">
                    <label for="lastName">Nom *</label>
                    <input type="text" id="lastName" name="lastName">
                </div>
            </div>

            <div id="companyFields" class="role-fields">
                <div class="form-group">
                    <label for="companyName">Nom de l'entreprise *</label>
                    <input type="text" id="companyName" name="companyName">
                </div>
            </div>

            <button type="submit" class="btn">S'inscrire</button>
        </form>

        <div class="link">
            <a href="index.php?route=login">Déjà un compte ? Se connecter</a>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('role');
        const candidateFields = document.getElementById('candidateFields');
        const companyFields = document.getElementById('companyFields');
        const form = document.getElementById('registerForm');

        roleSelect.addEventListener('change', function() {
            candidateFields.classList.remove('active');
            companyFields.classList.remove('active');
            
            if (this.value === 'candidate') {
                candidateFields.classList.add('active');
                document.getElementById('firstName').required = true;
                document.getElementById('lastName').required = true;
                document.getElementById('companyName').required = false;
            } else if (this.value === 'company') {
                companyFields.classList.add('active');
                document.getElementById('companyName').required = true;
                document.getElementById('firstName').required = false;
                document.getElementById('lastName').required = false;
            }
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = 'Les mots de passe ne correspondent pas';
                return;
            }
            
            if (password.length < 6) {
                document.getElementById('passwordError').textContent = 'Le mot de passe doit contenir au moins 6 caractères';
                return;
            }
            
            this.submit();
        });
    </script>
</body>
</html>