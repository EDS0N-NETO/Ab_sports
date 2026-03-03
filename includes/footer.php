</div> 

<style>
    :root {
        --primary: white; 
        --dark: #0d0d0d;    
        --light: #1a1a1a;   
        --gray: #cccccc;    
    }

    footer {
        background-color: var(--dark); 
        color: var(--gray);             
        text-align: center;
        padding: 1.5rem 0;
        border-top: 1px solid var(--gray);
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    footer p {
        margin-bottom: 0;
        color: var(--gray);
    }

    footer p strong {
        color: var(--primary); 
        font-weight: 700;
    }

    footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    footer a:hover {
        color: #3399ff;
        text-decoration: underline;
    }
</style>

<footer>
    <p>© <?php echo date('Y'); ?> <strong>AB_SPORTS</strong>. Todos os direitos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="/assets/js/scripts.js"></script>
</body>
</html>
