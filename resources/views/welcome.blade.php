<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BubbleWash Pro') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- 3D CSS Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2ecc71;
            --accent: #e74c3c;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Instrument Sans', sans-serif;
            cursor: none;
        }
        
        body {
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Background Bubbles */
        .bubbles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }
        
        .bubble {
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: floatBubble linear forwards;
            transform-origin: center;
        }
        
        @keyframes floatBubble {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
                transform: translateY(90vh) scale(1);
            }
            90% {
                opacity: 0.8;
            }
            95% {
                opacity: 0.8;
                transform: translateY(20px) scale(1);
            }
            100% {
                transform: translateY(0) scale(1.5);
                opacity: 0;
            }
        }
        
        .bubble.popping {
            animation: popBubble 0.3s ease-out forwards;
        }
        
        @keyframes popBubble {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }
            50% {
                transform: scale(1.8);
                opacity: 0.4;
            }
            100% {
                transform: scale(2.5);
                opacity: 0;
            }
        }
        
        /* Water Canvas */
        #waterCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            position: relative;
            z-index: 10;
        }
        
        /* Custom Cursor */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.8);
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transition: transform 0.1s ease;
        }
        
        .cursor-follower {
            position: fixed;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.5);
            pointer-events: none;
            z-index: 9998;
            transition: all 0.15s ease;
            mix-blend-mode: difference;
        }
        
        /* Header Styles */
        header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 15px 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 600;
            color: white;
        }
        
        .logo i {
            color: white;
            font-size: 28px;
            text-shadow: 0 0 10px rgba(52, 152, 219, 0.7);
        }
        
        nav {
            display: flex;
            gap: 15px;
        }
        
        .nav-btn {
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            backdrop-filter: blur(5px);
            position: relative;
            overflow: hidden;
        }
        
        .nav-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .nav-btn:hover:before {
            left: 100%;
        }
        
        .nav-btn.login {
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
        }
        
        .nav-btn.login:hover {
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .nav-btn.register {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            border: 2px solid transparent;
            font-weight: 600;
        }
        
        .nav-btn.register:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
        }
        
        /* Main Content */
        .main-content {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: center;
        }
        
        .text-content {
            flex: 1;
            min-width: 300px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transform-style: preserve-3d;
            transform: perspective(1000px);
            transition: var(--transition);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .text-content:hover {
            transform: perspective(1000px) rotateY(5deg) rotateX(5deg);
            background: rgba(255, 255, 255, 0.15);
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            transform-style: preserve-3d;
            transform: perspective(500px) translateZ(0);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .feature:hover {
            transform: perspective(500px) translateZ(10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 50%;
            font-size: 20px;
            backdrop-filter: blur(5px);
        }
        
        .feature-text {
            flex: 1;
        }
        
        .feature-text h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: white;
        }
        
        .feature-text p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .cta-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
            transform-style: preserve-3d;
            transform: perspective(500px) translateZ(0);
            position: relative;
            overflow: hidden;
        }
        
        .btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover:before {
            left: 100%;
        }
        
        .btn:hover {
            transform: perspective(500px) translateZ(10px);
        }
        
        .btn.primary {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
        }
        
        .btn.primary:hover {
            background: white;
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.4);
        }
        
        .btn.secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }
        
        .btn.secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.8);
        }
        
        /* Scene Container */
        .scene-container {
            flex: 1;
            min-width: 300px;
            height: 500px;
            position: relative;
            perspective: 1200px;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        
        .scene {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .scene.active {
            opacity: 1;
            transform: translateY(0);
            z-index: 2;
        }
        
        /* Scene Navigation */
        .scene-nav {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        
        .scene-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .scene-dot.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* Washing Machine Scene */
        .machine-container {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
        }
        
        .washing-machine {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 280px;
            height: 420px;
            transform-style: preserve-3d;
        }
        
        /* Machine Body */
        .machine-body {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #e0e0e0, #f5f5f5);
            border-radius: 20px;
            transform-style: preserve-3d;
            box-shadow: 
                inset 0 0 20px rgba(0,0,0,0.1),
                0 10px 30px rgba(0,0,0,0.3);
            border: 2px solid #d0d0d0;
        }
        
        /* Machine Top */
        .machine-top {
            position: absolute;
            top: -15px;
            left: 10px;
            width: calc(100% - 20px);
            height: 30px;
            background: linear-gradient(to bottom, #c0c0c0, #e0e0e0);
            border-radius: 15px 15px 5px 5px;
            transform: translateZ(15px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .control-panel {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            height: 60px;
            background: linear-gradient(to bottom, #2c3e50, #34495e);
            border-radius: 10px;
            transform: translateZ(10px);
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 15px;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.3);
        }
        
        .display {
            width: 120px;
            height: 30px;
            background: #1abc9c;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.3);
            animation: displayPulse 2s infinite;
        }
        
        @keyframes displayPulse {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 1; }
        }
        
        .control-knob {
            width: 25px;
            height: 25px;
            background: #e74c3c;
            border-radius: 50%;
            position: relative;
            box-shadow: 0 0 5px rgba(0,0,0,0.3);
        }
        
        .control-knob:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }
        
        /* Machine Door */
        .machine-door {
            position: absolute;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            border-radius: 50%;
            border: 15px solid #2c3e50;
            transform-style: preserve-3d;
            box-shadow: 
                inset 0 0 20px rgba(0,0,0,0.3),
                0 5px 15px rgba(0,0,0,0.3);
            overflow: hidden;
            z-index: 2;
        }
        
        .door-handle {
            position: absolute;
            top: 50%;
            right: -25px;
            transform: translateY(-50%);
            width: 30px;
            height: 60px;
            background: #e74c3c;
            border-radius: 10px;
            transform: translateZ(10px);
            box-shadow: 2px 0 5px rgba(0,0,0,0.3);
        }
        
        .door-handle:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 5px;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: #c0392b;
            border-radius: 2px;
        }
        
        .door-window {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 140px;
            height: 140px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            border: 8px solid #2c3e50;
            overflow: hidden;
        }
        
        .drum {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            border: 5px solid #7f8c8d;
            overflow: hidden;
            animation: spinDrum 8s infinite linear;
        }
        
        @keyframes spinDrum {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .drum-holes {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .drum-hole {
            position: absolute;
            width: 15px;
            height: 15px;
            background: #bdc3c7;
            border-radius: 50%;
        }
        
        .clothes {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .clothing-item {
            position: absolute;
            background: #3498db;
            border-radius: 3px;
            animation: floatClothes 4s infinite ease-in-out;
        }
        
        @keyframes floatClothes {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }
        
        .water {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60%;
            background: linear-gradient(to top, rgba(52, 152, 219, 0.6), rgba(41, 128, 185, 0.8));
            border-radius: 50% 50% 0 0;
            animation: waterFlow 5s infinite ease-in-out;
        }
        
        @keyframes waterFlow {
            0%, 100% { 
                height: 60%;
                transform: translateY(0);
            }
            50% { 
                height: 70%;
                transform: translateY(-5px);
            }
        }
        
        .machine-bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .machine-bubble {
            position: absolute;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            animation: machineBubbleRise 4s infinite ease-in-out;
        }
        
        @keyframes machineBubbleRise {
            0% { 
                transform: translateY(0) scale(0.5);
                opacity: 0;
            }
            20% { 
                opacity: 0.7;
            }
            100% { 
                transform: translateY(-100px) scale(1);
                opacity: 0;
            }
        }
        
        /* Machine Base */
        .machine-base {
            position: absolute;
            bottom: -20px;
            left: 0;
            width: 100%;
            height: 25px;
            background: linear-gradient(to bottom, #2c3e50, #34495e);
            border-radius: 0 0 15px 15px;
            transform: translateZ(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .feet {
            position: absolute;
            bottom: -10px;
            width: 25px;
            height: 10px;
            background: #e74c3c;
            border-radius: 5px 5px 0 0;
        }
        
        .foot-1 { left: 20px; }
        .foot-2 { right: 20px; }
        
        /* Water Supply */
        .water-supply {
            position: absolute;
            top: 50px;
            right: -40px;
            width: 30px;
            height: 120px;
            background: #3498db;
            transform: translateZ(5px);
            border-radius: 5px;
        }
        
        .water-supply:before {
            content: '';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 20px;
            background: #2980b9;
            border-radius: 10px 10px 0 0;
        }
        
        /* Drain Pipe */
        .drain-pipe {
            position: absolute;
            bottom: 50px;
            left: -40px;
            width: 30px;
            height: 80px;
            background: #7f8c8d;
            transform: translateZ(5px);
            border-radius: 5px;
        }
        
        .drain-pipe:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 20px;
            background: #95a5a6;
            border-radius: 0 0 10px 10px;
        }
        
        /* Folded Clothes Scene */
        .folded-clothes-container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .clothes-stack {
            position: relative;
            width: 200px;
            height: 200px;
        }
        
        .folded-item {
            position: absolute;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 24px;
            transition: transform 0.5s ease;
        }
        
        .folded-item:nth-child(1) {
            width: 120px;
            height: 160px;
            bottom: 0;
            left: 40px;
            z-index: 1;
            animation: stackFloat 6s infinite ease-in-out;
        }
        
        .folded-item:nth-child(2) {
            width: 130px;
            height: 170px;
            bottom: 10px;
            left: 35px;
            z-index: 2;
            background: #f8f9fa;
            animation: stackFloat 6s infinite ease-in-out 0.5s;
        }
        
        .folded-item:nth-child(3) {
            width: 140px;
            height: 180px;
            bottom: 20px;
            left: 30px;
            z-index: 3;
            background: #e9ecef;
            animation: stackFloat 6s infinite ease-in-out 1s;
        }
        
        @keyframes stackFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .fresh-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: rgba(46, 204, 113, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.5);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        /* Delivery Scene */
        .delivery-container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .delivery-truck {
            position: relative;
            width: 300px;
            height: 150px;
            animation: truckMove 15s infinite linear;
        }
        
        @keyframes truckMove {
            0% { transform: translateX(-350px); }
            100% { transform: translateX(350px); }
        }
        
        .truck-body {
            position: absolute;
            width: 200px;
            height: 80px;
            background: #e74c3c;
            border-radius: 10px 10px 0 0;
            top: 50px;
            left: 0;
        }
        
        .truck-cabin {
            position: absolute;
            width: 80px;
            height: 60px;
            background: #c0392b;
            border-radius: 10px 0 0 0;
            top: 50px;
            left: 180px;
        }
        
        .truck-window {
            position: absolute;
            width: 50px;
            height: 30px;
            background: #3498db;
            border-radius: 5px;
            top: 60px;
            left: 190px;
        }
        
        .wheel {
            position: absolute;
            width: 40px;
            height: 40px;
            background: #2c3e50;
            border-radius: 50%;
            bottom: 0;
        }
        
        .wheel-1 { left: 30px; }
        .wheel-2 { left: 150px; }
        .wheel-3 { left: 210px; }
        
        .wheel-inner {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #7f8c8d;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .delivery-box {
            position: absolute;
            width: 80px;
            height: 60px;
            background: white;
            border-radius: 5px;
            top: 30px;
            left: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            animation: boxBounce 2s infinite ease-in-out;
        }
        
        @keyframes boxBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        /* Happy Client Scene */
        .client-container {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .client-card {
            width: 250px;
            height: 300px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transform-style: preserve-3d;
            transform: perspective(1000px);
            position: relative;
            overflow: hidden;
        }
        
        .client-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .client-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .client-rating {
            color: #f39c12;
            margin-bottom: 15px;
        }
        
        .client-review {
            font-size: 0.9rem;
            color: #7f8c8d;
            line-height: 1.5;
            font-style: italic;
        }
        
        .quote-icon {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #3498db;
            opacity: 0.3;
            font-size: 40px;
        }
        
        .floating-hearts {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }
        
        .heart {
            position: absolute;
            color: #e74c3c;
            font-size: 20px;
            opacity: 0;
            animation: floatHeart 8s infinite linear;
        }
        
        @keyframes floatHeart {
            0% {
                transform: translateY(100px) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Stats Section */
        .stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }
        
        .stat-card {
            flex: 1;
            min-width: 200px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            text-align: center;
            transform-style: preserve-3d;
            transform: perspective(500px) translateZ(0);
            transition: var(--transition);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .stat-card:hover {
            transform: perspective(500px) translateZ(10px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            backdrop-filter: blur(5px);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        
        .stat-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }
            
            .scene-container {
                height: 400px;
            }
            
            .washing-machine {
                transform: translate(-50%, -50%) scale(0.8);
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .stats {
                flex-direction: column;
            }
            
            /* Restore cursor on mobile */
            * {
                cursor: auto;
            }
            
            .cursor, .cursor-follower {
                display: none;
            }
        }
        
        /* Animation for elements */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .floating {
            animation: float 5s infinite ease-in-out;
        }
    </style>
</head>
<body>
    <!-- Background Bubbles -->
    <div class="bubbles-container" id="bubblesContainer"></div>
    
    <!-- Water Canvas -->
    <canvas id="waterCanvas"></canvas>
    
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>
    
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-tshirt"></i>
                <span>BubbleWash Pro</span>
            </div>
            <nav>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-btn register">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-btn login">
                            <i class="fas fa-sign-in-alt"></i> Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-btn register">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>
        
        <div class="main-content">
            <div class="text-content floating">
                <h1>Professional Laundry Service</h1>
                <p class="subtitle">Experience the future of laundry with our advanced system. Schedule pickups, track your orders in real-time, and enjoy perfectly clean clothes delivered to your doorstep.</p>
                
                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Easy Scheduling</h3>
                            <p>Book a pickup in less than 60 seconds with our intuitive system.</p>
                        </div>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Real-time Tracking</h3>
                            <p>Follow your laundry from pickup to delivery with live updates.</p>
                        </div>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-stopwatch"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Fast Turnaround</h3>
                            <p>Get your clothes back clean and fresh in 24 hours or less.</p>
                        </div>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="#" class="btn primary">
                        <i class="fas fa-plus-circle"></i> Schedule Pickup
                    </a>
                    <a href="#" class="btn secondary">
                        <i class="fas fa-play-circle"></i> How It Works
                    </a>
                </div>
            </div>
            
            <!-- Scene Container -->
            <div class="scene-container">
                <!-- Washing Machine Scene -->
                <div class="scene active" id="scene-washing">
                    <div class="machine-container">
                        <div class="washing-machine">
                            <div class="machine-body">
                                <div class="machine-top"></div>
                                
                                <div class="control-panel">
                                    <div class="display">WASHING</div>
                                    <div class="control-knob"></div>
                                </div>
                                
                                <div class="machine-door">
                                    <div class="door-handle"></div>
                                    <div class="door-window">
                                        <div class="drum">
                                            <div class="drum-holes">
                                                <!-- Drum holes will be generated with JS -->
                                            </div>
                                            <div class="clothes">
                                                <!-- Clothing items will be generated with JS -->
                                            </div>
                                        </div>
                                        <div class="water">
                                            <div class="machine-bubbles">
                                                <!-- Machine bubbles will be generated with JS -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="water-supply"></div>
                                <div class="drain-pipe"></div>
                                
                                <div class="machine-base">
                                    <div class="feet foot-1"></div>
                                    <div class="feet foot-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Folded Clothes Scene -->
                <div class="scene" id="scene-folded">
                    <div class="folded-clothes-container">
                        <div class="clothes-stack">
                            <div class="folded-item">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <div class="folded-item">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <div class="folded-item">
                                <i class="fas fa-tshirt"></i>
                            </div>
                        </div>
                        <div class="fresh-icon">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Delivery Scene -->
                <div class="scene" id="scene-delivery">
                    <div class="delivery-container">
                        <div class="delivery-truck">
                            <div class="truck-body"></div>
                            <div class="truck-cabin"></div>
                            <div class="truck-window"></div>
                            <div class="wheel wheel-1">
                                <div class="wheel-inner"></div>
                            </div>
                            <div class="wheel wheel-2">
                                <div class="wheel-inner"></div>
                            </div>
                            <div class="wheel wheel-3">
                                <div class="wheel-inner"></div>
                            </div>
                            <div class="delivery-box">
                                <i class="fas fa-tshirt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Happy Client Scene -->
                <div class="scene" id="scene-client">
                    <div class="client-container">
                        <div class="client-card">
                            <div class="quote-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <div class="client-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="client-name">Sarah Johnson</div>
                            <div class="client-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="client-review">
                                "BubbleWash Pro has completely changed how I handle laundry. The service is fast, reliable, and my clothes have never looked better!"
                            </div>
                            <div class="floating-hearts">
                                <!-- Hearts will be generated with JS -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Scene Navigation -->
                <div class="scene-nav">
                    <div class="scene-dot active" data-scene="scene-washing"></div>
                    <div class="scene-dot" data-scene="scene-folded"></div>
                    <div class="scene-dot" data-scene="scene-delivery"></div>
                    <div class="scene-dot" data-scene="scene-client"></div>
                </div>
            </div>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">10K+</div>
                <div class="stat-text">Happy Customers</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="stat-number">50K+</div>
                <div class="stat-text">Items Washed</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="stat-number">5K+</div>
                <div class="stat-text">Pickups Completed</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number">4.9/5</div>
                <div class="stat-text">Customer Rating</div>
            </div>
        </div>
    </div>

    <script>
        // Background Bubbles with Pop Animation
        function createBackgroundBubbles() {
            const container = document.getElementById('bubblesContainer');
            const bubbleCount = 25;
            
            for (let i = 0; i < bubbleCount; i++) {
                createBubble(container);
            }
            
            // Continuously create new bubbles
            setInterval(() => {
                if (container.children.length < bubbleCount) {
                    createBubble(container);
                }
            }, 1000);
        }
        
        function createBubble(container) {
            const bubble = document.createElement('div');
            bubble.classList.add('bubble');
            
            // Randomize bubble properties
            const size = Math.random() * 40 + 10;
            const left = Math.random() * 100;
            const duration = Math.random() * 15 + 10;
            const delay = Math.random() * 5;
            
            bubble.style.width = `${size}px`;
            bubble.style.height = `${size}px`;
            bubble.style.left = `${left}%`;
            bubble.style.animationDuration = `${duration}s`;
            bubble.style.animationDelay = `${delay}s`;
            
            // Add pop animation when bubble reaches top
            setTimeout(() => {
                bubble.classList.add('popping');
                // Remove bubble after pop animation
                setTimeout(() => {
                    if (bubble.parentNode) {
                        bubble.parentNode.removeChild(bubble);
                    }
                }, 300);
            }, (duration * 1000) - 300);
            
            container.appendChild(bubble);
        }
        
        // Advanced Water Wave Effect
        class WaterWaveEffect {
            constructor() {
                this.canvas = document.getElementById('waterCanvas');
                this.ctx = this.canvas.getContext('2d');
                this.drops = [];
                this.waves = [];
                this.mouse = { x: 0, y: 0 };
                this.lastMouse = { x: 0, y: 0 };
                
                this.resize();
                this.initEvents();
                this.animate();
            }
            
            resize() {
                this.width = this.canvas.width = window.innerWidth;
                this.height = this.canvas.height = window.innerHeight;
            }
            
            initEvents() {
                window.addEventListener('resize', () => this.resize());
                
                document.addEventListener('mousemove', (e) => {
                    this.mouse.x = e.clientX;
                    this.mouse.y = e.clientY;
                    
                    // Create waves when mouse moves
                    const distance = Math.sqrt(
                        Math.pow(this.mouse.x - this.lastMouse.x, 2) + 
                        Math.pow(this.mouse.y - this.lastMouse.y, 2)
                    );
                    
                    if (distance > 10) {
                        this.createWave(this.mouse.x, this.mouse.y, Math.min(distance / 5, 20));
                        this.lastMouse.x = this.mouse.x;
                        this.lastMouse.y = this.mouse.y;
                    }
                    
                    // Create ripples occasionally
                    if (Math.random() > 0.8) {
                        this.createRipple(this.mouse.x, this.mouse.y, 0.3);
                    }
                });
                
                document.addEventListener('click', (e) => {
                    // Create splash on click
                    this.createSplash(e.clientX, e.clientY);
                });
                
                // Create ambient waves
                setInterval(() => {
                    if (Math.random() > 0.5) {
                        this.createWave(
                            Math.random() * this.width,
                            Math.random() * this.height,
                            5 + Math.random() * 10
                        );
                    }
                }, 1000);
            }
            
            createWave(x, y, intensity = 10) {
                this.waves.push({
                    x: x,
                    y: y,
                    radius: 5,
                    maxRadius: 80 + intensity * 5,
                    speed: 2 + intensity * 0.3,
                    alpha: 0.6,
                    lineWidth: 1 + intensity * 0.1
                });
            }
            
            createRipple(x, y, intensity = 1) {
                this.drops.push({
                    x: x,
                    y: y,
                    radius: 2,
                    maxRadius: 30 * intensity,
                    speed: 1 + Math.random() * 2,
                    alpha: 0.4
                });
            }
            
            createSplash(x, y) {
                // Create multiple ripples for splash effect
                for (let i = 0; i < 8; i++) {
                    const angle = (i / 8) * Math.PI * 2;
                    const distance = 10 + Math.random() * 20;
                    this.createRipple(
                        x + Math.cos(angle) * distance,
                        y + Math.sin(angle) * distance,
                        0.5
                    );
                }
                
                // Create a big wave
                this.createWave(x, y, 15);
            }
            
            animate() {
                this.ctx.clearRect(0, 0, this.width, this.height);
                
                // Draw water background with gradient
                const gradient = this.ctx.createLinearGradient(0, 0, 0, this.height);
                gradient.addColorStop(0, 'rgba(26, 41, 128, 0.3)');
                gradient.addColorStop(1, 'rgba(38, 208, 206, 0.2)');
                this.ctx.fillStyle = gradient;
                this.ctx.fillRect(0, 0, this.width, this.height);
                
                // Draw waves
                for (let i = 0; i < this.waves.length; i++) {
                    const wave = this.waves[i];
                    
                    // Draw wave
                    this.ctx.beginPath();
                    this.ctx.arc(wave.x, wave.y, wave.radius, 0, Math.PI * 2);
                    this.ctx.strokeStyle = `rgba(255, 255, 255, ${wave.alpha})`;
                    this.ctx.lineWidth = wave.lineWidth;
                    this.ctx.stroke();
                    
                    // Update wave properties
                    wave.radius += wave.speed;
                    wave.alpha -= 0.015;
                    wave.lineWidth -= 0.02;
                    
                    // Remove dead waves
                    if (wave.radius > wave.maxRadius || wave.alpha <= 0) {
                        this.waves.splice(i, 1);
                        i--;
                    }
                }
                
                // Draw ripples
                for (let i = 0; i < this.drops.length; i++) {
                    const drop = this.drops[i];
                    
                    // Draw ripple
                    this.ctx.beginPath();
                    this.ctx.arc(drop.x, drop.y, drop.radius, 0, Math.PI * 2);
                    this.ctx.strokeStyle = `rgba(255, 255, 255, ${drop.alpha})`;
                    this.ctx.lineWidth = 1;
                    this.ctx.stroke();
                    
                    // Update drop properties
                    drop.radius += drop.speed;
                    drop.alpha -= 0.02;
                    
                    // Remove dead drops
                    if (drop.radius > drop.maxRadius || drop.alpha <= 0) {
                        this.drops.splice(i, 1);
                        i--;
                    }
                }
                
                requestAnimationFrame(() => this.animate());
            }
        }
        
        // Custom Cursor
        class CustomCursor {
            constructor() {
                this.cursor = document.querySelector('.cursor');
                this.follower = document.querySelector('.cursor-follower');
                this.pos = { x: 0, y: 0 };
                this.followerPos = { x: 0, y: 0 };
                
                this.init();
            }
            
            init() {
                document.addEventListener('mousemove', (e) => {
                    this.pos.x = e.clientX;
                    this.pos.y = e.clientY;
                    
                    this.cursor.style.left = this.pos.x + 'px';
                    this.cursor.style.top = this.pos.y + 'px';
                });
                
                this.animate();
            }
            
            animate() {
                // Smooth follower movement
                this.followerPos.x += (this.pos.x - this.followerPos.x) * 0.1;
                this.followerPos.y += (this.pos.y - this.followerPos.y) * 0.1;
                
                this.follower.style.left = this.followerPos.x + 'px';
                this.follower.style.top = this.followerPos.y + 'px';
                
                requestAnimationFrame(() => this.animate());
            }
        }
        
        // Scene Management
        class SceneManager {
            constructor() {
                this.scenes = document.querySelectorAll('.scene');
                this.dots = document.querySelectorAll('.scene-dot');
                this.currentScene = 0;
                this.totalScenes = this.scenes.length;
                
                this.init();
            }
            
            init() {
                // Add click events to dots
                this.dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        this.switchToScene(index);
                    });
                });
                
                // Auto-rotate scenes
                setInterval(() => {
                    this.nextScene();
                }, 5000);
            }
            
            switchToScene(index) {
                // Update dots
                this.dots.forEach(dot => dot.classList.remove('active'));
                this.dots[index].classList.add('active');
                
                // Update scenes
                this.scenes.forEach(scene => scene.classList.remove('active'));
                this.scenes[index].classList.add('active');
                
                this.currentScene = index;
            }
            
            nextScene() {
                const nextIndex = (this.currentScene + 1) % this.totalScenes;
                this.switchToScene(nextIndex);
            }
        }
        
        // Create drum holes
        function createDrumHoles() {
            const drumHolesContainer = document.querySelector('.drum-holes');
            const holeCount = 24;
            const radius = 50;
            
            for (let i = 0; i < holeCount; i++) {
                const hole = document.createElement('div');
                hole.classList.add('drum-hole');
                
                // Calculate position in a circle
                const angle = (i / holeCount) * Math.PI * 2;
                const x = 50 + Math.cos(angle) * radius;
                const y = 50 + Math.sin(angle) * radius;
                
                hole.style.left = `${x}%`;
                hole.style.top = `${y}%`;
                hole.style.transform = 'translate(-50%, -50%)';
                
                drumHolesContainer.appendChild(hole);
            }
        }
        
        // Create clothing items
        function createClothingItems() {
            const clothesContainer = document.querySelector('.clothes');
            const itemCount = 8;
            
            for (let i = 0; i < itemCount; i++) {
                const item = document.createElement('div');
                item.classList.add('clothing-item');
                
                // Randomize clothing properties
                const width = Math.random() * 20 + 10;
                const height = Math.random() * 30 + 15;
                const left = Math.random() * 80 + 10;
                const top = Math.random() * 80 + 10;
                const color = `hsl(${Math.random() * 360}, 70%, 60%)`;
                const delay = Math.random() * 4;
                
                item.style.width = `${width}px`;
                item.style.height = `${height}px`;
                item.style.left = `${left}%`;
                item.style.top = `${top}%`;
                item.style.background = color;
                item.style.animationDelay = `${delay}s`;
                
                clothesContainer.appendChild(item);
            }
        }
        
        // Create machine bubbles
        function createMachineBubbles() {
            const bubblesContainer = document.querySelector('.machine-bubbles');
            const bubbleCount = 15;
            
            for (let i = 0; i < bubbleCount; i++) {
                const bubble = document.createElement('div');
                bubble.classList.add('machine-bubble');
                
                // Randomize bubble properties
                const size = Math.random() * 10 + 5;
                const left = Math.random() * 100;
                const delay = Math.random() * 5;
                const duration = Math.random() * 3 + 3;
                
                bubble.style.width = `${size}px`;
                bubble.style.height = `${size}px`;
                bubble.style.left = `${left}%`;
                bubble.style.animationDelay = `${delay}s`;
                bubble.style.animationDuration = `${duration}s`;
                
                bubblesContainer.appendChild(bubble);
            }
        }
        
        // Create floating hearts for client scene
        function createFloatingHearts() {
            const heartsContainer = document.querySelector('.floating-hearts');
            const heartCount = 8;
            
            for (let i = 0; i < heartCount; i++) {
                const heart = document.createElement('div');
                heart.classList.add('heart');
                heart.innerHTML = '<i class="fas fa-heart"></i>';
                
                // Randomize heart properties
                const left = Math.random() * 100;
                const delay = Math.random() * 8;
                const duration = 6 + Math.random() * 4;
                
                heart.style.left = `${left}%`;
                heart.style.animationDelay = `${delay}s`;
                heart.style.animationDuration = `${duration}s`;
                
                heartsContainer.appendChild(heart);
            }
        }
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize effects
            createBackgroundBubbles();
            new WaterWaveEffect();
            new CustomCursor();
            new SceneManager();
            createDrumHoles();
            createClothingItems();
            createMachineBubbles();
            createFloatingHearts();
            
            // Add hover effect to feature items
            const features = document.querySelectorAll('.feature');
            features.forEach(feature => {
                feature.addEventListener('mouseenter', function() {
                    this.style.transform = 'perspective(500px) translateZ(15px)';
                });
                
                feature.addEventListener('mouseleave', function() {
                    this.style.transform = 'perspective(500px) translateZ(0)';
                });
            });
        });
    </script>
</body>
</html>