<section id="contacto" class="section-gray contact-section">
    <div class="container contact-info-form">
        <div class="info-details">
            <h3>Oficina Central en Zacatecas</h3>
            <p>(+52) 492 123 4567</p>
            <p>cobrezac@cobrezac.com</p>
            <p>Zacatecas, Zacatecas 98160</p>
            
            @if(session('success'))
                <div class="alert alert-success" id="contact-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        
        <form action="{{ route('contacto.store') }}" method="POST" class="contact-form">
            @csrf
            
            <h4>Hable con nuestro equipo técnico. Detalle su requerimiento</h4>
            
            <input type="text" name="nombre" placeholder="Nombre Completo" required 
                   value="{{ old('nombre') }}" class="@error('nombre') is-invalid @enderror">
            @error('nombre')
                <div class="error-message">{{ $message }}</div>
            @enderror
            
            <input type="email" name="email" placeholder="Correo Electrónico" required
                   value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
            
            
            <textarea name="mensaje" placeholder="Tipo de Proyecto (Tendido, Subestación, Mantenimiento)..." 
                      rows="4" required class="@error('mensaje') is-invalid @enderror">{{ old('mensaje') }}</textarea>
            @error('mensaje')
                <div class="error-message">{{ $message }}</div>
            @enderror
            
            <button type="submit" class="btn-primary">
                <span id="submit-text">Enviar Mensaje</span>
                <span id="loading-spinner" style="display:none;">Enviando...</span>
            </button>
        </form>
    </div>
</section>

<!-- Agrega este CSS en tu style.css -->
<style>
.alert {
    padding: 15px;
    border-radius: 4px;
    margin: 15px 0;
}
.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
.error-message {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 5px;
    margin-bottom: 10px;
}
.is-invalid {
    border-color: #dc3545 !important;
}
</style>

<!-- Agrega este JavaScript para mejorar la UX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.contact-form');
    const submitBtn = form.querySelector('button[type="submit"]');
    const submitText = document.getElementById('submit-text');
    const loadingSpinner = document.getElementById('loading-spinner');
    
    form.addEventListener('submit', function() {
        submitText.style.display = 'none';
        loadingSpinner.style.display = 'inline';
        submitBtn.disabled = true;
    });
    
    // Auto-scroll al formulario si hay errores o éxito
    @if(session('scroll_to') == 'contacto' || $errors->any())
        document.getElementById('contacto').scrollIntoView({
            behavior: 'smooth'
        });
        
        // Auto-ocultar mensaje de éxito después de 5 segundos
        @if(session('success'))
            setTimeout(function() {
                const successMsg = document.getElementById('contact-success');
                if(successMsg) {
                    successMsg.style.transition = 'opacity 0.5s';
                    successMsg.style.opacity = '0';
                    setTimeout(() => successMsg.remove(), 500);
                }
            }, 5000);
        @endif
    @endif
});
</script>