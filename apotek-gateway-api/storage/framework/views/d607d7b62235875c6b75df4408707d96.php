<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi API - Apotek API Gateway</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Swagger UI CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui.css" />
    
    <style>
        /* Base styles matching modern aesthetics */
        body {
            margin: 0;
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Custom Premium Header */
        header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-icon {
            background: linear-gradient(135deg, #f53003 0%, #ff6b4a 100%);
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(245, 48, 3, 0.3);
        }

        .header-title h1 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            background: linear-gradient(to right, #ffffff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-title p {
            margin: 0.15rem 0 0 0;
            font-size: 0.8rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .header-right a {
            background-color: rgba(255, 255, 255, 0.08);
            color: #f1f5f9;
            text-decoration: none;
            padding: 0.6rem 1.2rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header-right a:hover {
            background-color: #ffffff;
            color: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.1);
        }

        /* Swagger UI Overrides to match theme */
        .swagger-ui {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            padding-bottom: 3rem;
        }

        /* Hide default topbar */
        .swagger-ui .topbar {
            display: none;
        }

        /* Customizing Information Container */
        .swagger-ui .info {
            margin: 30px 0;
            background: #ffffff;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
        }

        .swagger-ui .info .title {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            color: #0f172a;
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .swagger-ui .info li, .swagger-ui .info p, .swagger-ui .info td {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #475569;
        }

        .swagger-ui .info h3 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-top: 1.5rem;
            color: #1e293b;
        }

        /* Authorize Button customization */
        .swagger-ui .btn.authorize {
            background-color: #10b981;
            color: #ffffff;
            border-color: #10b981;
            border-radius: 0.375rem;
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
        }

        .swagger-ui .btn.authorize:hover {
            background-color: #059669;
            border-color: #059669;
        }

        .swagger-ui .btn.authorize svg {
            fill: #ffffff;
        }

        /* Scheme container decoration */
        .swagger-ui .scheme-container {
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            margin: 20px 0;
            padding: 1.5rem 2rem;
        }

        /* Make endpoint tags layout cleaner */
        .swagger-ui .opblock-tag-section {
            background: #ffffff;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .swagger-ui .opblock-tag {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
            background-color: #f8fafc;
        }

        .swagger-ui .opblock {
            margin: 0.75rem 1.5rem !important;
            border-radius: 0.5rem !important;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }

        .swagger-ui .opblock .opblock-summary {
            padding: 0.75rem 1rem;
        }

        /* Buttons and inputs */
        .swagger-ui input[type=email], 
        .swagger-ui input[type=password], 
        .swagger-ui input[type=search], 
        .swagger-ui input[type=text], 
        .swagger-ui textarea {
            border-radius: 0.375rem;
            border: 1px solid #cbd5e1;
            padding: 0.5rem 0.75rem;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        .swagger-ui .btn {
            border-radius: 0.375rem;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body>

    <!-- Premium Custom Header -->
    <header>
        <div class="header-left">
            <div class="logo-icon">+</div>
            <div class="header-title">
                <h1>Apotek API Gateway</h1>
                <p>Dokumentasi Swagger API v1.0.0</p>
            </div>
        </div>
        <div class="header-right">
            <a href="<?php echo e(url('/')); ?>">Kembali ke Beranda</a>
        </div>
    </header>

    <!-- Swagger UI DOM Container -->
    <div id="swagger-ui"></div>

    <!-- Swagger UI Scripts -->
    <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-bundle.js" charset="UTF-8"></script>
    <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-standalone-preset.js" charset="UTF-8"></script>
    <script>
        window.onload = function() {
            // Build a system that defines the Swagger UI instance
            const ui = SwaggerUIBundle({
                url: "<?php echo e(asset('openapi.yaml')); ?>",
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "BaseLayout",
                persistAuthorization: true,
                docExpansion: "list",
                defaultModelsExpandDepth: 1
            });
            window.ui = ui;
        };
    </script>
</body>
</html>
<?php /**PATH C:\Users\User\Downloads\apotek-getaway-api\apotek-getaway-api\resources\views/swagger.blade.php ENDPATH**/ ?>