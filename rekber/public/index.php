<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Rekening Bersama (Rekber) - Solusi aman untuk transaksi online">
    <meta name="keywords" content="rekber, rekening bersama, transaksi aman, escrow, jual beli online">
    <title>Rekening Bersama (Rekber) - Transaksi Online Aman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --gray: #95a5a6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header & Navigation */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 20px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .auth-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .btn i {
            margin-right: 5px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Hero Section */
        .hero {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary), #2980b9);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.1"><polygon fill="white" points="0,1000 1000,0 1000,1000"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            animation: fadeInUp 1s ease;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease 0.2s both;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            animation: fadeInUp 1s ease 0.4s both;
        }
        
        .hero .btn {
            animation: fadeInUp 1s ease 0.6s both;
        }
        
        /* Features Section */
        .features {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background-color: var(--primary);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }
        .feature-card:nth-child(5) { animation-delay: 0.5s; }
        .feature-card:nth-child(6) { animation-delay: 0.6s; }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }
        
        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        /* How It Works */
        .how-it-works {
            padding: 80px 0;
            background-color: var(--light);
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 50px;
        }
        
        .step {
            flex: 1;
            min-width: 200px;
            text-align: center;
            padding: 0 15px;
            position: relative;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .step:nth-child(1) { animation-delay: 0.1s; }
        .step:nth-child(2) { animation-delay: 0.2s; }
        .step:nth-child(3) { animation-delay: 0.3s; }
        .step:nth-child(4) { animation-delay: 0.4s; }
        .step:nth-child(5) { animation-delay: 0.5s; }
        .step:nth-child(6) { animation-delay: 0.6s; }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 40px;
            right: -15px;
            width: 50%;
            height: 2px;
            background-color: var(--primary);
            transition: width 0.5s ease;
        }
        
        .step:hover::after {
            width: 60%;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .step-number::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.2);
            transform: scale(0);
            border-radius: 50%;
            transition: transform 0.3s ease;
        }
        
        .step:hover .step-number::before {
            transform: scale(1);
        }
        
        .step:hover .step-number {
            transform: scale(1.1);
        }
        
        /* Testimonials */
        .testimonials {
            padding: 80px 0;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .testimonial-card:nth-child(1) { animation-delay: 0.1s; }
        .testimonial-card:nth-child(2) { animation-delay: 0.2s; }
        .testimonial-card:nth-child(3) { animation-delay: 0.3s; }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            position: relative;
        }
        
        .testimonial-text::before {
            content: '"';
            font-size: 3rem;
            color: var(--primary);
            position: absolute;
            top: -20px;
            left: -10px;
            opacity: 0.3;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--gray);
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: transform 0.3s ease;
        }
        
        .testimonial-card:hover .author-avatar {
            transform: scale(1.1);
        }
        
        /* Security Section */
        .security {
            padding: 80px 0;
            background-color: var(--dark);
            color: white;
        }
        
        .security-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .security-card {
            background-color: rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .security-card:nth-child(1) { animation-delay: 0.1s; }
        .security-card:nth-child(2) { animation-delay: 0.2s; }
        .security-card:nth-child(3) { animation-delay: 0.3s; }
        
        .security-card:hover {
            transform: translateY(-10px);
            background-color: rgba(255,255,255,0.15);
        }
        
        .security-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--secondary);
            transition: transform 0.3s ease;
        }
        
        .security-card:hover .security-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            margin-bottom: 20px;
            font-size: 1.2rem;
            position: relative;
            display: inline-block;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 2px;
            background-color: var(--primary);
            bottom: -8px;
            left: 0;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }
        
        .footer-links li:hover {
            transform: translateX(5px);
        }
        
        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #bdc3c7;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
            }
            
            .nav-links {
                margin: 20px 0;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 5px 10px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .step:not(:last-child)::after {
                display: none;
            }
            
            .steps {
                flex-direction: column;
                gap: 40px;
            }
        }
        
        /* Dashboard Styles */
        .dashboard {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        
        .sidebar {
            width: 250px;
            background-color: var(--dark);
            color: white;
            padding: 20px 0;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background-color: var(--primary);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu a:hover::before, .sidebar-menu a.active::before {
            transform: scaleY(1);
        }
        
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
        }
        
        .stat-icon.primary {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--primary);
        }
        
        .stat-icon.success {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--secondary);
        }
        
        .stat-icon.warning {
            background-color: rgba(243, 156, 18, 0.2);
            color: var(--warning);
        }
        
        .stat-icon.danger {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--danger);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .transaction-list {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .transaction-header {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr 1fr 1fr;
            padding: 15px 20px;
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        
        .transaction-item {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr 1fr 1fr;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            align-items: center;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateX(-20px);
            animation: fadeInLeft 0.5s ease forwards;
        }
        
        .transaction-item:nth-child(1) { animation-delay: 0.1s; }
        .transaction-item:nth-child(2) { animation-delay: 0.2s; }
        .transaction-item:nth-child(3) { animation-delay: 0.3s; }
        .transaction-item:nth-child(4) { animation-delay: 0.4s; }
        
        .transaction-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
        
        .transaction-item:last-child {
            border-bottom: none;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-validated {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .transaction-item:hover .status-badge {
            transform: scale(1.05);
        }
        
        /* Chat Interface */
        .chat-container {
            display: flex;
            height: 600px;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .chat-sidebar {
            width: 300px;
            border-right: 1px solid #eee;
            overflow-y: auto;
        }
        
        .chat-list {
            list-style: none;
        }
        
        .chat-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .chat-item:hover, .chat-item.active {
            background-color: #f5f7fa;
        }
        
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        
        .message {
            max-width: 70%;
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 18px;
            position: relative;
            opacity: 0;
            transform: translateY(10px);
            animation: messageAppear 0.3s ease forwards;
        }
        
        .message-sent {
            background-color: var(--primary);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }
        
        .message-received {
            background-color: #f1f1f1;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }
        
        .message-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 5px;
            text-align: right;
        }
        
        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid #eee;
        }
        
        .chat-input input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .chat-input input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .chat-input button {
            margin-left: 10px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .chat-input button:hover {
            background-color: #2980b9;
            transform: scale(1.05);
        }
        
        /* Transaction Form */
        .transaction-form {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Payment Instructions */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .payment-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .payment-card:nth-child(1) { animation-delay: 0.1s; }
        .payment-card:nth-child(2) { animation-delay: 0.2s; }
        .payment-card:nth-child(3) { animation-delay: 0.3s; }
        
        .payment-card:hover {
            transform: translateY(-5px);
        }
        
        .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
            transition: transform 0.3s ease;
        }
        
        .payment-card:hover .payment-icon {
            transform: scale(1.1);
        }
        
        /* Admin Panel */
        .admin-panel {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: calc(100vh - 70px);
        }
        
        .admin-content {
            padding: 30px;
        }
        
        .settings-form {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 800px;
        }
        
        /* 2FA Authentication */
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f5f7fa;
        }
        
        .auth-card {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .auth-card h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark);
        }
        
        .auth-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .auth-tab.active {
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }
        
        .auth-tab:hover {
            background-color: #f5f7fa;
        }
        
        .qrcode-container {
            text-align: center;
            margin: 20px 0;
        }
        
        .qrcode {
            width: 200px;
            height: 200px;
            background-color: #f8f9fa;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #ddd;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .qrcode:hover {
            border-color: var(--primary);
            background-color: #f0f8ff;
        }
        
        /* Check Transaction Page */
        .check-transaction {
            padding: 80px 0;
        }
        
        .search-box {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto 40px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .search-form {
            display: flex;
            margin-top: 20px;
        }
        
        .search-form input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .search-form input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .search-form button {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            padding: 0 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .search-form button:hover {
            background-color: #2980b9;
        }
        
        /* Fees Page */
        .fees {
            padding: 80px 0;
        }
        
        .fees-table {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 40px;
        }
        
        .fees-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 15px 20px;
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        
        .fees-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateX(-20px);
            animation: fadeInLeft 0.5s ease forwards;
        }
        
        .fees-item:nth-child(1) { animation-delay: 0.1s; }
        .fees-item:nth-child(2) { animation-delay: 0.2s; }
        .fees-item:nth-child(3) { animation-delay: 0.3s; }
        .fees-item:nth-child(4) { animation-delay: 0.4s; }
        
        .fees-item:hover {
            background-color: #f8f9fa;
        }
        
        .fees-item:last-child {
            border-bottom: none;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal-show {
            opacity: 1;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transform: scale(0.7);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .modal-content-show {
            transform: scale(1);
            opacity: 1;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
            transition: color 0.3s ease;
        }
        
        .close-modal:hover {
            color: var(--dark);
        }
        
        /* Tabs */
        .tabs {
            margin-bottom: 30px;
        }
        
        .tab-header {
            display: flex;
            border-bottom: 1px solid #eee;
        }
        
        .tab-link {
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .tab-link.active {
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }
        
        .tab-link:hover {
            background-color: #f5f7fa;
        }
        
        .tab-content {
            padding: 20px 0;
        }
        
        .tab-pane {
            display: none;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        
        .tab-pane.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        
        .tab-pane.fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        .tab-pane.fade-out {
            animation: fadeOut 0.3s ease;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }
        
        /* Efek ripple untuk tombol */
        .btn {
            position: relative;
            overflow: hidden;
        }
        
        .ripple {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.7);
            transform: scale(0);
            animation: ripple 0.6s linear;
        }
        
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        /* Animasi untuk pencarian */
        .searching {
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(0.95); }
            100% { transform: scale(1); }
        }
        
        .highlight {
            animation: highlight 2s ease;
        }
        
        @keyframes highlight {
            0% { background-color: transparent; }
            50% { background-color: rgba(52, 152, 219, 0.2); }
            100% { background-color: transparent; }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.html" class="logo"><i class="fas fa-shield-alt"></i> Rekber</a>
                <ul class="nav-links">
                    <li><a href="index.html">Beranda</a></li>
                    <li><a href="cara-kerja.html">Cara Kerja</a></li>
                    <li><a href="biaya.html">Biaya</a></li>
                    <li><a href="cek-transaksi.html">Cek Transaksi</a></li>
                    <li><a href="faq.html">FAQ</a></li>
                    <li><a href="testimoni.html">Testimoni</a></li>
                </ul>
                <div class="auth-buttons">
                    <button class="btn btn-outline" onclick="openLoginModal()"><i class="fas fa-sign-in-alt"></i> Masuk</button>
                    <button class="btn btn-primary" onclick="openRegisterModal()"><i class="fas fa-user-plus"></i> Daftar</button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Rekening Bersama Aman untuk Transaksi Online</h1>
                <p>Layanan rekening bersama terpercaya yang melindungi pembeli dan penjual dalam transaksi online dengan sistem escrow yang aman dan fitur keamanan berlapis.</p>
                <button class="btn btn-primary"><i class="fas fa-play-circle"></i> Mulai Transaksi</button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Memilih Rekber Kami?</h2>
                <p>Kami menyediakan solusi lengkap untuk transaksi online yang aman dan terpercaya</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Keamanan Berlapis</h3>
                    <p>Dilengkapi dengan 2FA (PIN + Google Authenticator) dan enkripsi data untuk melindungi transaksi Anda.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h3>Transaksi Aman</h3>
                    <p>Dana disimpan di rekening bersama hingga transaksi selesai, melindungi pembeli dan penjual.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Proses Cepat</h3>
                    <p>Validasi pembayaran manual yang cepat dan pencairan dana tepat waktu.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-comments"></i></div>
                    <h3>Komunikasi Langsung</h3>
                    <p>Sistem chat terintegrasi antara pembeli dan penjual untuk koordinasi yang mudah.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3>Laporan Lengkap</h3>
                    <p>Riwayat transaksi dan laporan keuangan yang detail untuk pembeli dan penjual.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                    <h3>Berbagai Metode Bayar</h3>
                    <p>Transfer bank, QRIS, Virtual Account, dan metode pembayaran lainnya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Security Section -->
    <section class="security">
        <div class="container">
            <div class="section-title">
                <h2>Keamanan Terjamin</h2>
                <p>Kami menggunakan teknologi keamanan terbaru untuk melindungi data dan transaksi Anda</p>
            </div>
            <div class="security-grid">
                <div class="security-card">
                    <div class="security-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>2FA Berlapis</h3>
                    <p>Autentikasi dua faktor dengan kombinasi PIN dan Google Authenticator untuk akses yang aman.</p>
                </div>
                <div class="security-card">
                    <div class="security-icon"><i class="fas fa-database"></i></div>
                    <h3>Data Terenkripsi</h3>
                    <p>Semua data transaksi dan informasi pribadi dienkripsi dengan teknologi terkini.</p>
                </div>
                <div class="security-card">
                    <div class="security-icon"><i class="fas fa-user-shield"></i></div>
                    <h3>Perlindungan Akun</h3>
                    <p>Sistem deteksi aktivitas mencurigakan dan notifikasi keamanan real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Bagaimana Cara Kerjanya?</h2>
                <p>Proses transaksi rekening bersama yang sederhana dan aman</p>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Buat Transaksi</h3>
                    <p>Pembeli dan penjual sepakat untuk menggunakan rekber dan mengisi data transaksi.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Pembayaran</h3>
                    <p>Pembeli melakukan pembayaran ke rekening rekber sesuai instruksi.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Validasi</h3>
                    <p>Admin rekber memvalidasi pembayaran secara manual.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Pengiriman</h3>
                    <p>Penjual mengirimkan barang/jasa setelah pembayaran divalidasi.</p>
                </div>
                <div class="step">
                    <div class="step-number">5</div>
                    <h3>Konfirmasi</h3>
                    <p>Pembeli memverifikasi dan mengonfirmasi penerimaan barang/jasa.</p>
                </div>
                <div class="step">
                    <div class="step-number">6</div>
                    <h3>Pencairan</h3>
                    <p>Dana dicairkan ke penjual setelah konfirmasi atau otomatis setelah 2x24 jam.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Apa Kata Pengguna?</h2>
                <p>Testimoni dari pembeli dan penjual yang telah menggunakan layanan kami</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Sebagai penjual online, rekber sangat membantu meningkatkan kepercayaan pembeli. Transaksi jadi lebih aman dan lancar."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <h4>Budi Santoso</h4>
                            <p>Penjual Elektronik</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Saya sering beli barang dari seller yang belum dikenal. Dengan rekber, saya merasa lebih aman karena uang tidak langsung ke penjual."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <h4>Sarah Wijaya</h4>
                            <p>Pembeli Online</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Prosesnya cepat dan admin responsif. Sistem chat-nya memudahkan komunikasi dengan pembeli tanpa perlu aplikasi lain."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <h4>Andi Pratama</h4>
                            <p>Penjual Fashion</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Rekber</h3>
                    <p>Layanan rekening bersama terpercaya untuk transaksi online yang aman antara pembeli dan penjual.</p>
                </div>
                <div class="footer-column">
                    <h3>Layanan</h3>
                    <ul class="footer-links">
                        <li><a href="cara-kerja.html">Cara Kerja</a></li>
                        <li><a href="biaya.html">Biaya Layanan</a></li>
                        <li><a href="syarat-ketentuan.html">Syarat & Ketentuan</a></li>
                        <li><a href="kebijakan-privasi.html">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Bantuan</h3>
                    <ul class="footer-links">
                        <li><a href="faq.html">FAQ</a></li>
                        <li><a href="panduan.html">Panduan Pengguna</a></li>
                        <li><a href="kontak.html">Hubungi Kami</a></li>
                        <li><a href="lapor-masalah.html">Laporkan Masalah</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Kontak</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope"></i> Email: info@rekber.com</li>
                        <li><i class="fas fa-phone"></i> Telepon: (021) 1234-5678</li>
                        <li><i class="fab fa-whatsapp"></i> WhatsApp: 0812-3456-7890</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Rekber. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Masuk ke Akun Anda</h3>
                <button class="close-modal" onclick="closeLoginModal()">&times;</button>
            </div>
            <div class="auth-tabs">
                <div class="auth-tab active" onclick="switchAuthTab('login')">Login</div>
                <div class="auth-tab" onclick="switchAuthTab('2fa')">2FA</div>
            </div>
            <div id="loginTab" class="tab-pane active">
                <form id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">Email atau Username</label>
                        <input type="text" id="loginEmail" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
                </form>
                <p style="text-align: center; margin-top: 15px;">
                    <a href="#" style="color: var(--primary);">Lupa password?</a>
                </p>
            </div>
            <div id="2faTab" class="tab-pane">
                <div class="form-group">
                    <label for="pinCode">PIN 6 Digit</label>
                    <input type="text" id="pinCode" class="form-control" maxlength="6" placeholder="XXXXXX">
                </div>
                <div class="form-group">
                    <label for="googleAuth">Kode Google Authenticator</label>
                    <input type="text" id="googleAuth" class="form-control" placeholder="6-digit code">
                </div>
                <button class="btn btn-primary" style="width: 100%;">Verifikasi</button>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Daftar Akun Baru</h3>
                <button class="close-modal" onclick="closeRegisterModal()">&times;</button>
            </div>
            <form id="registerForm">
                <div class="form-group">
                    <label for="regName">Nama Lengkap</label>
                    <input type="text" id="regName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="regPhone">Nomor Telepon</label>
                    <input type="tel" id="regPhone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="regConfirmPassword">Konfirmasi Password</label>
                    <input type="password" id="regConfirmPassword" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="checkbox" id="agreeTerms" required>
                    <label for="agreeTerms">Saya menyetujui <a href="#" style="color: var(--primary);">Syarat & Ketentuan</a> dan <a href="#" style="color: var(--primary);">Kebijakan Privasi</a></label>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
            </form>
        </div>
    </div>

    <!-- JavaScript untuk interaktivitas dengan transisi -->
    <script>
        // Fungsi untuk modal login dengan transisi
        function openLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.style.display = 'flex';
            
            // Tambahkan class untuk animasi
            setTimeout(() => {
                modal.classList.add('modal-show');
                document.querySelector('#loginModal .modal-content').classList.add('modal-content-show');
            }, 10);
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginModal');
            const modalContent = document.querySelector('#loginModal .modal-content');
            
            modal.classList.remove('modal-show');
            modalContent.classList.remove('modal-content-show');
            
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Fungsi untuk modal register dengan transisi
        function openRegisterModal() {
            const modal = document.getElementById('registerModal');
            modal.style.display = 'flex';
            
            // Tambahkan class untuk animasi
            setTimeout(() => {
                modal.classList.add('modal-show');
                document.querySelector('#registerModal .modal-content').classList.add('modal-content-show');
            }, 10);
        }

        function closeRegisterModal() {
            const modal = document.getElementById('registerModal');
            const modalContent = document.querySelector('#registerModal .modal-content');
            
            modal.classList.remove('modal-show');
            modalContent.classList.remove('modal-content-show');
            
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Fungsi untuk switch tab dengan animasi slide
        function switchAuthTab(tabName) {
            const tabs = document.querySelectorAll('.auth-tab');
            const panes = document.querySelectorAll('.tab-pane');
            
            // Animasi keluar untuk tab aktif sebelumnya
            const activePane = document.querySelector('.tab-pane.active');
            if (activePane) {
                activePane.classList.add('fade-out');
                setTimeout(() => {
                    activePane.classList.remove('active', 'fade-out');
                }, 200);
            }
            
            // Hapus class active dari semua tab
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Tambahkan class active ke tab yang dipilih
            if (tabName === 'login') {
                document.querySelector('.auth-tab:nth-child(1)').classList.add('active');
                setTimeout(() => {
                    document.getElementById('loginTab').classList.add('active', 'fade-in');
                }, 200);
            } else {
                document.querySelector('.auth-tab:nth-child(2)').classList.add('active');
                setTimeout(() => {
                    document.getElementById('2faTab').classList.add('active', 'fade-in');
                }, 200);
            }
            
            // Hapus class fade-in setelah animasi selesai
            setTimeout(() => {
                document.querySelector('.tab-pane.active').classList.remove('fade-in');
            }, 500);
        }

        // Tutup modal saat klik di luar konten
        window.onclick = function(event) {
            const loginModal = document.getElementById('loginModal');
            const registerModal = document.getElementById('registerModal');
            
            if (event.target === loginModal) {
                closeLoginModal();
            }
            if (event.target === registerModal) {
                closeRegisterModal();
            }
        }

        // Animasi untuk transaksi
        function animateTransactionItem(element, delay) {
            setTimeout(() => {
                element.style.opacity = '0';
                element.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateX(0)';
                }, 50);
            }, delay);
        }

        // Contoh data transaksi
        const transactions = [
            { id: 'TRX001', buyer: 'Budi Santoso', seller: 'Toko Elektronik', amount: 'Rp 1.500.000', status: 'pending', date: '12 Nov 2023' },
            { id: 'TRX002', buyer: 'Sarah Wijaya', seller: 'Fashion Store', amount: 'Rp 750.000', status: 'validated', date: '11 Nov 2023' },
            { id: 'TRX003', buyer: 'Andi Pratama', seller: 'Gadget Shop', amount: 'Rp 2.300.000', status: 'completed', date: '10 Nov 2023' },
            { id: 'TRX004', buyer: 'Rina Melati', seller: 'Book Store', amount: 'Rp 450.000', status: 'cancelled', date: '09 Nov 2023' }
        ];
        
        // Fungsi untuk menampilkan transaksi di dashboard dengan animasi
        function displayTransactions() {
            const transactionList = document.getElementById('transaction-list');
            if (transactionList) {
                transactionList.innerHTML = '';
                
                transactions.forEach((transaction, index) => {
                    const statusClass = `status-${transaction.status}`;
                    const transactionItem = document.createElement('div');
                    transactionItem.className = 'transaction-item';
                    transactionItem.innerHTML = `
                        <div>${transaction.id}</div>
                        <div>${transaction.buyer} → ${transaction.seller}</div>
                        <div>${transaction.amount}</div>
                        <div><span class="status-badge ${statusClass}">${transaction.status}</span></div>
                        <div>${transaction.date}</div>
                    `;
                    transactionList.appendChild(transactionItem);
                    
                    // Tambahkan animasi dengan delay bertahap
                    animateTransactionItem(transactionItem, index * 100);
                });
            }
        }
        
        // Panggil fungsi untuk menampilkan transaksi
        displayTransactions();
        
        // Fungsi untuk mengirim pesan di chat dengan animasi
        const chatForm = document.getElementById('chat-form');
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const messageInput = document.getElementById('message-input');
                const message = messageInput.value.trim();
                
                if (message) {
                    const messagesContainer = document.getElementById('chat-messages');
                    const messageElement = document.createElement('div');
                    messageElement.className = 'message message-sent';
                    
                    const now = new Date();
                    const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                                      now.getMinutes().toString().padStart(2, '0');
                    
                    messageElement.innerHTML = `
                        <div>${message}</div>
                        <div class="message-time">${timeString}</div>
                    `;
                    
                    messagesContainer.appendChild(messageElement);
                    
                    // Scroll ke bawah dengan smooth
                    messagesContainer.scrollTo({
                        top: messagesContainer.scrollHeight,
                        behavior: 'smooth'
                    });
                    
                    // Kosongkan input
                    messageInput.value = '';
                    
                    // Simulasi respons
                    simulateAdminResponse();
                }
            });
        }
        
        // Fungsi untuk simulasi respons admin dengan animasi
        function simulateAdminResponse() {
            const responses = [
                "Pembayaran Anda sudah kami terima dan sedang divalidasi.",
                "Barang sudah dikirim oleh penjual. Silakan tunggu dan verifikasi ketika sudah diterima.",
                "Terima kasih, dana akan segera kami cairkan ke penjual."
            ];
            
            const randomResponse = responses[Math.floor(Math.random() * responses.length)];
            const messagesContainer = document.getElementById('chat-messages');
            
            if (messagesContainer) {
                setTimeout(() => {
                    const messageElement = document.createElement('div');
                    messageElement.className = 'message message-received';
                    
                    const now = new Date();
                    const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                                      now.getMinutes().toString().padStart(2, '0');
                    
                    messageElement.innerHTML = `
                        <div>${randomResponse}</div>
                        <div class="message-time">${timeString}</div>
                    `;
                    
                    messagesContainer.appendChild(messageElement);
                    
                    // Scroll ke bawah dengan smooth
                    messagesContainer.scrollTo({
                        top: messagesContainer.scrollHeight,
                        behavior: 'smooth'
                    });
                }, 2000);
            }
        }
        
        // Fungsi untuk tab system dengan animasi
        function openTab(evt, tabName) {
            // Animasi keluar untuk tab aktif sebelumnya
            const activeTabContent = document.querySelector('.tab-pane.active');
            if (activeTabContent) {
                activeTabContent.classList.add('fade-out');
                setTimeout(() => {
                    activeTabContent.classList.remove('active', 'fade-out');
                }, 200);
            }
            
            // Remove active class from all tab links
            const tabLinks = document.getElementsByClassName("tab-link");
            for (let i = 0; i < tabLinks.length; i++) {
                tabLinks[i].classList.remove("active");
            }
            
            // Show the current tab and add active class dengan animasi
            setTimeout(() => {
                document.getElementById(tabName).classList.add('active', 'fade-in');
                evt.currentTarget.classList.add("active");
            }, 200);
            
            // Hapus class fade-in setelah animasi selesai
            setTimeout(() => {
                document.getElementById(tabName).classList.remove('fade-in');
            }, 500);
        }
        
        // Animasi untuk stat cards
        function animateStats() {
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);
            });
        }
        
        // Default open first tab
        document.addEventListener('DOMContentLoaded', function() {
            const firstTab = document.querySelector('.tab-link');
            if (firstTab) {
                firstTab.classList.add('active');
            }
            
            const firstTabContent = document.querySelector('.tab-pane');
            if (firstTabContent) {
                firstTabContent.classList.add('active');
            }
            
            // Jalankan animasi stats
            animateStats();
            
            // Tambahkan event listener untuk semua tombol dengan efek ripple
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    // Efek ripple
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });

        // Fungsi untuk search dengan animasi
        function searchTransaction() {
            const searchInput = document.getElementById('searchTransaction');
            const searchButton = document.getElementById('searchButton');
            
            if (searchButton) {
                searchButton.addEventListener('click', function() {
                    this.classList.add('searching');
                    setTimeout(() => {
                        this.classList.remove('searching');
                        // Simulasi pencarian
                        if (searchInput.value.trim() !== '') {
                            // Animasi hasil pencarian
                            const results = document.querySelectorAll('.transaction-item');
                            results.forEach((item, index) => {
                                setTimeout(() => {
                                    item.classList.add('highlight');
                                    setTimeout(() => {
                                        item.classList.remove('highlight');
                                    }, 2000);
                                }, index * 100);
                            });
                        }
                    }, 1000);
                });
            }
        }

        // Panggil fungsi search
        searchTransaction();
    </script>
</body>
</html>