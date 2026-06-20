<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EduTrack — Seguimiento académico en un solo lugar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
  <div class="binder-rail" aria-hidden="true"></div>

  <!-- ===== HEADER / NAV ===== -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="{{ route('home') }}#inicio" class="logo">
        <span class="logo-mark" aria-hidden="true">ET</span>
        <span class="logo-text">Edu<em>Track</em></span>
      </a>

      <nav class="nav" id="nav">
        <a href="#problema">El problema</a>
        <a href="#caracteristicas">Características</a>
        <a href="#precios">Planes</a>
        <a href="#opiniones">Opiniones</a>
        @auth
          <a href="{{ route('dashboard') }}" class="nav-cta">Mi panel</a>
        @else
          <a href="{{ route('login') }}">Iniciar sesión</a>
          <a href="{{ route('register') }}" class="nav-cta">Prueba gratis</a>
        @endauth
      </nav>

      <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main>
    <!-- ===== HERO ===== -->
    <section class="hero" id="inicio">
      <div class="container hero-inner">
        <div class="hero-copy">
          <p class="eyebrow">Plataforma SaaS para instituciones educativas</p>
          <h1>
            El cuaderno de calificaciones de tu institución,
            <span class="highlight">por fin en un solo lugar</span>.
          </h1>
          <p class="hero-lead">
            EduTrack reúne notas, asistencia, tareas y reportes de toda tu institución
            en una sola plataforma web. Sin planillas sueltas, sin grupos de WhatsApp,
            sin información perdida.
          </p>
          <div class="hero-actions">
            @auth
              <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir a mi panel</a>
            @else
              <a href="{{ route('register') }}" class="btn btn-primary">Inicia tu prueba gratis</a>
            @endauth
            <a href="#caracteristicas" class="btn btn-ghost">Ver cómo funciona</a>
          </div>
          <p class="hero-note">Sin tarjeta de crédito · Configuración en menos de un día</p>
        </div>

        <div class="hero-visual">
          <div class="report-card" role="img" aria-label="Vista previa del panel de EduTrack mostrando materias y avance académico">
            <div class="report-card__header">
              <span class="report-card__title">Panel de Ana Flores</span>
              <span class="report-card__tag">8vo semestre</span>
            </div>
            <ul class="report-card__list">
              <li>
                <span class="subject">Programación Web</span>
                <span class="grade grade--high">88.5</span>
                <span class="bar"><span class="bar__fill" style="--value:88%"></span></span>
              </li>
              <li>
                <span class="subject">Base de Datos</span>
                <span class="grade grade--mid">75.0</span>
                <span class="bar"><span class="bar__fill" style="--value:75%"></span></span>
              </li>
              <li>
                <span class="subject">Redes</span>
                <span class="grade grade--high">90.0</span>
                <span class="bar"><span class="bar__fill" style="--value:90%"></span></span>
              </li>
              <li>
                <span class="subject">Inglés Técnico</span>
                <span class="grade grade--mid">68.0</span>
                <span class="bar"><span class="bar__fill" style="--value:68%"></span></span>
              </li>
            </ul>
            <div class="report-card__footer">
              <span>Asistencia general</span>
              <strong>96%</strong>
            </div>
          </div>
          <div class="hero-photo">
            <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=900&q=60" alt="Estudiante revisando su progreso académico en una laptop" loading="lazy">
          </div>
        </div>
      </div>
    </section>

    <!-- ===== PROBLEMA / SOLUCIÓN ===== -->
    <section class="problem" id="problema">
      <div class="container">
        <p class="eyebrow eyebrow--center">Por qué EduTrack</p>
        <h2 class="section-title">La información académica está repartida en demasiados lugares</h2>

        <div class="problem-grid">
          <div class="problem-col problem-col--pain">
            <h3>Hoy, sin EduTrack</h3>
            <ul class="check-list check-list--pain">
              <li>Las notas viven en hojas de Excel distintas por cada docente.</li>
              <li>La asistencia se anota a mano y se pierde entre cuadernos.</li>
              <li>Las tareas se avisan por WhatsApp y se mezclan con otros mensajes.</li>
              <li>Los directivos no tienen reportes claros para tomar decisiones.</li>
            </ul>
          </div>

          <div class="problem-photo">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=60" alt="Profesora explicando frente a estudiantes en un aula" loading="lazy">
          </div>

          <div class="problem-col problem-col--solution">
            <h3>Con EduTrack</h3>
            <ul class="check-list check-list--solution">
              <li>Notas centralizadas por materia, parcial y estudiante, en tiempo real.</li>
              <li>Asistencia digital con un clic, visible para docentes y tutores.</li>
              <li>Tareas con fecha límite y notificaciones automáticas.</li>
              <li>Reportes listos para exportar y compartir con la dirección.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== CARACTERÍSTICAS ===== -->
    <section class="features" id="caracteristicas">
      <div class="container">
        <p class="eyebrow eyebrow--center">Qué incluye la plataforma</p>
        <h2 class="section-title">Cinco módulos pensados para el día a día académico</h2>

        <div class="features-grid">
          <article class="feature-card">
            <span class="feature-code">MOD · NOTAS</span>
            <h3>Panel del estudiante</h3>
            <p>Cada estudiante ve sus notas, asistencias y tareas pendientes de todas sus materias en una sola pantalla.</p>
          </article>

          <article class="feature-card">
            <span class="feature-code">MOD · CALIF</span>
            <h3>Registro de calificaciones</h3>
            <p>Los docentes ingresan notas por materia y parcial, y los cambios se reflejan al instante en el panel del estudiante.</p>
          </article>

          <article class="feature-card">
            <span class="feature-code">MOD · ASIST</span>
            <h3>Control de asistencia</h3>
            <p>Registro digital de presentes, ausentes y justificados por fecha y materia, sin planillas de papel.</p>
          </article>

          <article class="feature-card">
            <span class="feature-code">MOD · TAREAS</span>
            <h3>Gestión de tareas</h3>
            <p>Los docentes publican tareas con fecha de entrega y los estudiantes ven su estado: pendiente, entregado o atrasado.</p>
          </article>

          <article class="feature-card">
            <span class="feature-code">MOD · REPORTES</span>
            <h3>Reportes y notificaciones</h3>
            <p>Reportes automáticos por estudiante, curso o institución, además de alertas por correo sobre tareas y calificaciones.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== PRECIOS ===== -->
    <section class="pricing" id="precios">
      <div class="container">
        <p class="eyebrow eyebrow--center">Planes y precios</p>
        <h2 class="section-title">Un plan para cada tamaño de institución</h2>

        <div class="pricing-grid">
          <div class="price-card">
            <h3>Aula</h3>
            <p class="price-tag"><span class="price-amount">Bs 0</span><span class="price-period">/mes</span></p>
            <p class="price-desc">Para un docente que quiere probar EduTrack con un curso.</p>
            <ul class="price-features">
              <li>1 docente y hasta 40 estudiantes</li>
              <li>Registro de notas y asistencia</li>
              <li>Gestión de tareas básica</li>
              <li>Soporte por correo</li>
            </ul>
            <a href="{{ route('register') }}" class="btn btn-outline">Empezar gratis</a>
          </div>

          <div class="price-card price-card--featured">
            <span class="price-badge">Más elegido</span>
            <h3>Institución</h3>
            <p class="price-tag"><span class="price-amount">Bs 350</span><span class="price-period">/mes</span></p>
            <p class="price-desc">Para colegios o facultades que necesitan gestionar varios cursos.</p>
            <ul class="price-features">
              <li>Docentes y estudiantes ilimitados</li>
              <li>Reportes por curso e institución</li>
              <li>Notificaciones automáticas</li>
              <li>Soporte prioritario</li>
            </ul>
            <a href="#" class="btn btn-primary" data-open-modal="contactoModal">Hablar con ventas</a>
          </div>

          <div class="price-card">
            <h3>Red educativa</h3>
            <p class="price-tag"><span class="price-amount">A medida</span></p>
            <p class="price-desc">Para redes de colegios o universidades con varias sedes.</p>
            <ul class="price-features">
              <li>Múltiples instituciones en una cuenta</li>
              <li>Panel comparativo entre sedes</li>
              <li>Integraciones a medida</li>
              <li>Acompañamiento dedicado</li>
            </ul>
            <a href="#" class="btn btn-outline" data-open-modal="contactoModal">Hablar con ventas</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== PRUEBA SOCIAL ===== -->
    <section class="social-proof" id="opiniones">
      <div class="container">
        <p class="eyebrow eyebrow--center">Resultados esperados</p>
        <h2 class="section-title">Pensado junto a docentes y directivos</h2>

        <div class="stats-row">
          <div class="stat">
            <span class="stat-number">-40%</span>
            <span class="stat-label">tiempo en tareas administrativas</span>
          </div>
          <div class="stat">
            <span class="stat-number">+25%</span>
            <span class="stat-label">tareas entregadas a tiempo</span>
          </div>
          <div class="stat">
            <span class="stat-number">1</span>
            <span class="stat-label">plataforma para toda la institución</span>
          </div>
        </div>

        <div class="testimonials">
          <figure class="testimonial">
            <img src="https://images.unsplash.com/photo-1580894732444-8ecded7900cd?auto=format&fit=crop&w=200&h=200&q=60" alt="Retrato de Luis Quispe" loading="lazy" class="testimonial-photo">
            <blockquote>
              "Antes pasaba horas pasando notas de mi cuaderno a una hoja de Excel.
              Con EduTrack las registro una sola vez y mis estudiantes las ven al momento."
            </blockquote>
            <figcaption>Luis Quispe<span>Docente de Programación Web</span></figcaption>
          </figure>

          <figure class="testimonial">
            <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=200&h=200&q=60" alt="Retrato de Carlos Mamani" loading="lazy" class="testimonial-photo">
            <blockquote>
              "Como administrador, por fin tengo reportes claros de asistencia y
              rendimiento por institución, sin pedirle planillas a cada docente."
            </blockquote>
            <figcaption>Carlos Mamani<span>Administrador, Colegio San Andrés</span></figcaption>
          </figure>

          <figure class="testimonial">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&h=200&q=60" alt="Retrato de Sofía Condori" loading="lazy" class="testimonial-photo">
            <blockquote>
              "Ya no se me pasa ninguna tarea. Veo mis notas, mi asistencia y lo que
              debo entregar en una sola pantalla."
            </blockquote>
            <figcaption>Sofía Condori<span>Estudiante de Redes</span></figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- ===== FORMULARIO DE REGISTRO (visual, redirige al registro real) ===== -->
    <section class="signup" id="registro">
      <div class="container signup-inner">
        <div class="signup-copy">
          <p class="eyebrow">Empieza hoy</p>
          <h2 class="section-title section-title--light">Reserva tu acceso anticipado a EduTrack</h2>
          <p>
            Crea tu cuenta gratuita y empieza a usar EduTrack en tu institución
            en cuestión de minutos.
          </p>
        </div>

        <div class="signup-form" style="display:flex; flex-direction:column; gap:16px; align-items:center; justify-content:center; text-align:center;">
          <p style="color:var(--ink-soft);">¿Listo para empezar? Crea tu cuenta gratuita ahora mismo.</p>
          <a href="{{ route('register') }}" class="btn btn-primary btn-block">Crear mi cuenta gratis</a>
          <p style="font-size:0.85rem; color:var(--ink-soft);">¿Ya tienes cuenta? <a href="{{ route('login') }}" style="color:var(--blue-dark); font-weight:600;">Inicia sesión</a></p>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <span class="logo-text logo-text--footer">Edu<em>Track</em></span>
        <p>Seguimiento académico para colegios y universidades, en una sola plataforma.</p>
        <p class="footer-contact">
          <a href="mailto:fma6002305@est.univalle.edu">fma6002305@est.univalle.edu</a>
        </p>
      </div>

      <nav class="footer-links" aria-label="Enlaces legales">
        <a href="#terminos" data-open-modal="terminosModal">Términos y condiciones</a>
        <a href="#privacidad" data-open-modal="privacidadModal">Política de privacidad</a>
        <a href="{{ route('register') }}">Contacto</a>
      </nav>

      <p class="footer-copy">© 2026 EduTrack. Proyecto académico — Programación Web 2.</p>
    </div>
  </footer>

  <!-- ===== MODAL TÉRMINOS Y CONDICIONES ===== -->
  <div class="modal" id="terminosModal" role="dialog" aria-modal="true" aria-labelledby="terminosTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__content modal__content--doc">
      <button class="modal__close" data-close-modal aria-label="Cerrar">&times;</button>
      <h3 id="terminosTitle">Términos y condiciones</h3>
      <p class="modal__meta">Documento de ejemplo con fines académicos — Proyecto EduTrack.</p>
      <div class="modal__body">
        <h4>1. Aceptación de los términos</h4>
        <p>Al registrarte o usar EduTrack, aceptas estas condiciones de uso. Si no estás de acuerdo, te pedimos no utilizar la plataforma.</p>

        <h4>2. Descripción del servicio</h4>
        <p>EduTrack es una plataforma SaaS para la gestión académica (notas, asistencia, tareas y reportes) dirigida a colegios y universidades.</p>

        <h4>3. Cuentas de usuario</h4>
        <p>Cada institución, docente y estudiante es responsable de mantener la confidencialidad de sus credenciales de acceso.</p>

        <h4>4. Planes y pagos</h4>
        <p>Los planes de pago se facturan de forma mensual. Las pruebas gratuitas no requieren tarjeta de crédito y pueden cancelarse en cualquier momento.</p>

        <h4>5. Limitación de responsabilidad</h4>
        <p>EduTrack se ofrece "tal cual"; el equipo trabaja para mantener el servicio disponible, pero no garantiza un funcionamiento ininterrumpido.</p>
      </div>
    </div>
  </div>

  <!-- ===== MODAL POLÍTICA DE PRIVACIDAD ===== -->
  <div class="modal" id="privacidadModal" role="dialog" aria-modal="true" aria-labelledby="privacidadTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__content modal__content--doc">
      <button class="modal__close" data-close-modal aria-label="Cerrar">&times;</button>
      <h3 id="privacidadTitle">Política de privacidad</h3>
      <p class="modal__meta">Documento de ejemplo con fines académicos — Proyecto EduTrack.</p>
      <div class="modal__body">
        <h4>1. Información que recopilamos</h4>
        <p>Al registrarte solicitamos nombre, correo electrónico, institución y rol (estudiante, docente o administrativo).</p>

        <h4>2. Uso de la información</h4>
        <p>Usamos estos datos para crear tu cuenta, contactarte sobre tu prueba gratuita y mejorar la plataforma.</p>

        <h4>3. Almacenamiento y seguridad</h4>
        <p>Tu información se guarda de forma segura y solo el personal autorizado de EduTrack puede acceder a ella.</p>

        <h4>4. Tus derechos</h4>
        <p>Puedes solicitar acceso, corrección o eliminación de tus datos personales escribiendo al correo de contacto.</p>

        <h4>5. Cambios a esta política</h4>
        <p>Esta política puede actualizarse. Notificaremos cualquier cambio importante a los usuarios registrados.</p>
      </div>
    </div>
  </div>

  <!-- ===== MODAL CONTACTO DE VENTAS ===== -->
  <div class="modal" id="contactoModal" role="dialog" aria-modal="true" aria-labelledby="contactoTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__content modal__content--contact">
      <button class="modal__close" data-close-modal aria-label="Cerrar">&times;</button>
      <h3 id="contactoTitle">Habla con nuestro equipo de ventas</h3>
      <p>Elige por dónde prefieres que te contactemos:</p>
      <div class="contact-options">
        <a href="https://wa.me/59170165935?text=Hola%2C%20quiero%20m%C3%A1s%20informaci%C3%B3n%20sobre%20EduTrack" target="_blank" rel="noopener" class="contact-option contact-option--whatsapp">
          <span>WhatsApp</span>
          <span class="contact-option__arrow">→</span>
        </a>
        <a href="https://www.facebook.com/aldo.flores.86665" target="_blank" rel="noopener" class="contact-option contact-option--facebook">
          <span>Facebook</span>
          <span class="contact-option__arrow">→</span>
        </a>
        <a href="https://www.instagram.com/aldoflores370/?hl=es" target="_blank" rel="noopener" class="contact-option contact-option--instagram">
          <span>Instagram</span>
          <span class="contact-option__arrow">→</span>
        </a>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>