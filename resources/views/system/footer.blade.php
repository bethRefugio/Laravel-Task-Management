<style>
    .tm-footer {
        margin-top: 2.5rem;
        padding: 1.5rem 0 1rem 0;
        border-top: 1px solid #eef0f3;
    }

    .tm-footer-brand {
        font-weight: 700;
        color: #344767;
        font-size: 0.9rem;
    }

    .tm-footer-tagline {
        color: #8898aa;
        font-size: 0.8rem;
    }

    .tm-footer-links a {
        color: #8898aa;
        font-size: 0.85rem;
        text-decoration: none;
        margin-left: 1.25rem;
        transition: color .15s ease;
    }

    .tm-footer-links a:first-child {
        margin-left: 0;
    }

    .tm-footer-links a:hover {
        color: #2f8863;
    }

    .tm-footer-links i {
        margin-right: 0.35rem;
    }
</style>

<footer class="tm-footer">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between gy-2">
            <div class="col-lg-6 text-center text-lg-start">
                <div class="tm-footer-brand">Laravel Task Management</div>
                <div class="tm-footer-tagline">
                    &copy; {{ date('Y') }} &middot; made with <i class="fa fa-heart text-danger" aria-hidden="true"></i> by Elizabeth Refugio
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-end tm-footer-links">
                <a href="https://github.com/bethRefugio" target="_blank" rel="noopener">
                    <i class="fab fa-github" aria-hidden="true"></i>bethRefugio
                </a>
                <a href="https://github.com/bethRefugio/Laravel-Task-Management" target="_blank" rel="noopener">
                    <i class="fas fa-code-branch" aria-hidden="true"></i>Source
                </a>
            </div>
        </div>
    </div>
</footer>