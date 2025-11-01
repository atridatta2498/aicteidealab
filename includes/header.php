<style>
     :root {
            --primary-color: #f32165;
            --secondary-color:rgb(3, 156, 24);
            --accent-color: #1976D2;
            --text-color: #333;
            --bg-color: #f8f9fa;
        }
    .header {
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        color: white;
        text-align: center;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
    }

    .header h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .header p {
        font-size: 14px;
        opacity: 0.9;
        margin-top: 5px;
    }

    @media (max-width: 768px) {
        .header h1 {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .header h1 {
            font-size: 18px;
        }

        .header {
            padding: 10px;
        }
    }
</style>

<div class="header">
    <h1>AICTE IDEA LAB@SRI VASAVI ENGINEERING COLLEGE</h1>
</div>
