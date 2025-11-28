<div class="container">
    <?php if (!empty($_SESSION['msg'])): ?>
        <div id="alert-msg" class="alert alert-success notification" role="alert">
            <?= $_SESSION['msg'] ?>
        </div>
        <?php $_SESSION['msg'] = ''; ?>
    <?php endif; ?>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const alert = document.getElementById("alert-msg");
        if (alert) {
            // entrada
            setTimeout(() => alert.classList.add("show"), 100);

            // saida
            setTimeout(() => {
                alert.style.opacity = "0";
                alert.style.right = "-300px";
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
    });
</script>