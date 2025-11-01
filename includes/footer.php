<style>
    .footer {
        background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
        color: white;
        font-weight: 700;
        text-align: center;
        padding: 0px;
        position: fixed;
        bottom: 0;
        width: 100%;
        font-size: 12px;
        z-index: 1000;
    }

    @media (max-width: 768px) {
        .footer {
            font-size: 11px;
            padding: 8px;
        }
    }

    @media (max-width: 480px) {
        .footer {
            font-size: 10px;
            padding: 6px;
        }
    }
</style>
 <div class="footer">
        <p>&copy<?php echo date("Y");?> SRI VASAVI AICTE  IDEA LAB<br>
        Developed By  Atri Datta Lanka</p>
    </div>