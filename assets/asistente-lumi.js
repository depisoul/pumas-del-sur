/* ============================================================
   LUMI — Asistente virtual de Pumas del Sur
   Motor de conversación basado en conocimiento (offline, seguro).
   Tiene una base de datos con toda la info de Pumas y responde
   con matching inteligente de palabras clave.
   ============================================================ */

(function () {
  'use strict';

  // ============ BASE DE CONOCIMIENTO ============
  // Cada entrada: { keywords:[], respuesta: "", links:[{texto,url}] }
  // El motor busca la entrada con más coincidencias de keywords.
  var KB = [
    {
      keywords: ['hola', 'buenas', 'hey', 'holi', 'buenos dias', 'buenas tardes', 'buenas noches', 'que tal', 'como estas'],
      respuesta: "¡Hola! 😊 Soy <strong>Lumi</strong>, la asistente de Pumas del Sur. Estoy acá para ayudarte a conocer nuestra labor, cómo donar o cómo sumarte como voluntario. ¿Qué te gustaría saber?",
      quick: ['¿Qué es Pumas?', 'Cómo donar', 'Ser voluntario', 'Contacto']
    },
    {
      keywords: ['que es pumas', 'quienes son', 'que hacen', 'sobre pumas', 'que es', 'mision', 'proposito', 'de que se trata', 'que es pumas del sur'],
      respuesta: "<strong>Pumas del Sur</strong> es una asociación civil que trabaja hace más de 35 años por la niñez en situación de vulnerabilidad. Brindamos contención, educación, alimentación y esperanza a chicos y chicas de la zona sur del conurbano bonaerense. 🐾 Tenemos varios programas: Jardín Pumitas, Casa del Niño, Adolescentes y Jóvenes, y una Cooperativa.",
      links: [{texto: 'Ver nuestra historia', url: 'historia.html'}, {texto: 'Nuestro propósito', url: 'proposito.html'}]
    },
    {
      keywords: ['donar', 'donacion', 'donaciones', 'aportar', 'aporte', 'colaborar', 'colaboracion', 'ayuda economica', 'dinero', 'plata', 'transferir', 'transferencia', 'mercadopago', 'mercado pago', 'mp', 'cvu', 'alias', 'cbu', 'cuenta', 'dono', 'donamos', 'donar dinero', 'donar plata'],
      respuesta: "¡Gracias por querer colaborar! 💛 Podés donar de tres formas:\n\n<strong>1. Online con Mercado Pago</strong> — botón 'Donar con Mercado Pago' en la página de Ayudanos.\n<strong>2. Transferencia</strong> — Mercado Pago, CVU: 0000003100081671584871, Alias: pumasdelsur.\n<strong>3. Donación mensual</strong> — suscribite desde el formulario y se descuenta solo cada mes.",
      links: [{texto: 'Ir a donar', url: 'ayudanos.html'}]
    },
    {
      keywords: ['voluntario', 'voluntariado', 'voluntaria', 'ayudar como voluntario', 'sumarme', 'quiero ayudar', 'colaborar con mi tiempo', 'trabajar ahi', 'dejarme huella'],
      respuesta: "¡Qué lindo que querés ser voluntario! 🤝 Necesitamos personas comprometidas que aporten su tiempo, conocimientos y energía. Es una experiencia transformadora, tanto para los chicos como para vos. Escribinos y te contamos las áreas donde necesitamos ayuda.",
      links: [{texto: 'Quiero ser voluntario', url: 'ayudanos.html#voluntariado'}, {texto: 'Contacto', url: 'contacto.html'}]
    },
    {
      keywords: ['insumos', 'donar cosas', 'donar ropa', 'donar computadora', 'donar computadoras', 'computadora', 'computadoras', 'materiales', 'donaciones en especie', 'que necesitan', 'que falta', 'elementos', 'utensilios', 'tecnologia', 'donar libros', 'libros'],
      respuesta: "Recibimos materiales en perfecto estado que transforman nuestro día a día: 🖥️ Computadoras y tecnología, 🍳 Elementos de cocina, 📚 Materiales didácticos, 👕 Ropa en excelente estado. Escribinos antes de acercarlos para coordinar la entrega.",
      links: [{texto: 'Ver qué necesitamos', url: 'ayudanos.html#insumos'}]
    },
    {
      keywords: ['jardin', 'pumitas', 'jardin de infantes', 'guarderia', 'chicos chiquitos', 'inicial'],
      respuesta: "<strong>Jardín Pumitas</strong> 🌱 es nuestro programa de educación inicial. Acompañamos a los más chiquitos en su primera etapa de aprendizaje, con contención pedagógica y afectiva. Es donde empieza todo el camino de Pumas.",
      links: [{texto: 'Conocer el Jardín Pumitas', url: 'jardin.html'}]
    },
    {
      keywords: ['casa del nino', 'casa del niño', 'casa', 'donde estan', 'sede', 'lugar', 'domicilio', 'direccion'],
      respuesta: "<strong>Casa del Niño</strong> 🏠 es el corazón de Pumas del Sur: el lugar físico donde los chicos concurren todos los días. Ahí comen, juegan, aprenden y reciben contención. Es mucho más que un edificio, es su segundo hogar.",
      links: [{texto: 'Conocer la Casa del Niño', url: 'casa-del-nino.html'}]
    },
    {
      keywords: ['jovenes', 'adolescentes', 'adolescente', 'joven', 'mas grandes', 'teenagers', 'adolescencia'],
      respuesta: "Nuestro programa de <strong>Adolescentes y Jóvenes</strong> 🌟 acompaña a los chicos que ya pasaron por la Casa del Niño en su etapa más compleja. Los ayudamos con su proyecto de vida, talleres, contención y oportunidades laborales a través de la Cooperativa.",
      links: [{texto: 'Conocer el programa', url: 'jovenes.html'}]
    },
    {
      keywords: ['cooperativa', 'trabajo', 'empleo', 'emprendimiento', 'laboral', 'oficio', 'talleres laborales'],
      respuesta: "La <strong>Cooperativa de Trabajo Pumas</strong> 🛠️ es el brazo productivo: permite que los jóvenes y las familias generen ingresos mediante emprendimientos y oficios. Es trabajo digno y autogestionado, con los valores de Pumas.",
      links: [{texto: 'Conocer la Cooperativa', url: 'cooperativa.html'}]
    },
    {
      keywords: ['historia', 'cuando empezo', 'fundacion', 'origen', 'cuantos años', 'antiguedad', 'trayectoria', 'aniversario'],
      respuesta: "Pumas del Sur nació hace más de <strong>35 años</strong> 🎉 con el sueño de acompañar a los chicos de la zona sur del conurbano. Desde entonces, miles de niños pasaron por nuestra Casa y muchos hoy son adultos que dejaron su huella. Mirá nuestra historia en video:",
      links: [{texto: 'Ver historia', url: 'historia.html'}]
    },
    {
      keywords: ['organizacion', 'equipo', 'quienes trabajan', 'directivos', 'presidente', 'autoridades', 'staff', 'gente de pumas'],
      respuesta: "Pumas del Sur es una asociación civil sin fines de lucro. Trabajamos con un equipo de profesionales, voluntarios y la Comisión Directiva. Conocé cómo estamos organizados y quiénes nos impulsan día a día.",
      links: [{texto: 'Ver organización', url: 'organizacion.html'}]
    },
    {
      keywords: ['contacto', 'contactar', 'telefono', 'mail', 'email', 'correo', 'whatsapp', 'donde escribir', 'como hablar', 'direccion'],
      respuesta: "Podés contactarnos así: 📧 <strong>info@pumasdelsur.org.ar</strong> — también tenemos un formulario de contacto en la página. ¡Escribinos cuando quieras, te respondemos a la brevedad!",
      links: [{texto: 'Ir a contacto', url: 'contacto.html'}]
    },
    {
      keywords: ['donde queda', 'ubicacion', 'mapa', 'como llegar', 'esta en', 'zona sur', 'conurbano', 'direccion fisica'],
      respuesta: "Estamos en la <strong>zona sur del conurbano bonaerense</strong> 📍. Para visitarnos o acercar donaciones, lo mejor es coordinar antes escribiéndonos a info@pumasdelsur.org.ar. Así te esperamos y te recibimos como corresponde.",
      links: [{texto: 'Contacto', url: 'contacto.html'}]
    },
    {
      keywords: ['gracias', 'muchas gracias', 'genial', 'excelente', 'perfecto', 'buenisimo', 'genial gracias', 'mil gracias', 'te agradezco'],
      respuesta: "¡Gracias a vos por interesarte en Pumas del Sur! 💛 Cada gesto cuenta. Si tenés otra duda, acá estoy. Y si querés sumar tu granito de arena, cada aporte llega directo a los chicos. 🐾"
    },
    {
      keywords: ['chau', 'adios', 'nos vemos', 'hasta luego', 'bye', 'me voy', 'cerrar', 'listo', 'nada mas'],
      respuesta: "¡Hasta pronto! 🌟 Fue un gusto ayudarte. Volvé cuando quieras. Un abrazo de los chicos de Pumas. 💛🐾"
    },
    {
      keywords: ['quien sos', 'como te llamas', 'tu nombre', 'que sos', 'sos un bot', 'sos ia', 'sos robot', 'que es lumi'],
      respuesta: "Soy <strong>Lumi</strong> ✨, la asistente virtual de Pumas del Sur. Mi nombre significa 'luz', porque represento la esperanza que Pumas lleva a los chicos. Estoy acá para guiarte y contarte todo lo que necesitás saber. ¡No soy una persona, pero tengo mucho cariño para dar! 😊"
    }
  ];

  // Respuesta por defecto (cuando no entiende)
  var DEFAULT = "Mmm, no estoy segura de entender eso 🤔. Pero puedo ayudarte con: <strong>cómo donar</strong>, <strong>ser voluntario</strong>, los <strong>programas</strong> (Jardín, Casa del Niño, Jóvenes, Cooperativa), <strong>historia</strong> o <strong>contacto</strong>. ¿Sobre cuál querés saber?";

  // ============ MOTOR DE MATCHING ============
  function normalizar(texto) {
    return texto.toLowerCase()
      .replace(/á/g, 'a').replace(/é/g, 'e').replace(/í/g, 'i')
      .replace(/ó/g, 'o').replace(/ú/g, 'u').replace(/ü/g, 'u')
      .replace(/ñ/g, 'n').replace(/[^a-z0-9\s]/g, ' ')
      .replace(/\s+/g, ' ').trim();
  }

  // Stemming básico: quita terminaciones comunes del español
  function raiz(palabra) {
    return palabra
      .replace(/(mente|acion|aciones|amiento|imientos|acion|adores|adoras|antes|ancia|encias|cion|sion)$/, '')
      .replace(/(ando|iendo|ado|ido|ar|er|ir|ando|iendo|amos|emos|imos|aste|iste|aron|ieron|aba|ia|ias|aba|aban|ia|ian)$/, '')
      .replace(/(os|as|es|a|o|s)$/, '');
  }

  function encontrarRespuesta(textoUsuario) {
    var texto = normalizar(textoUsuario);
    if (!texto) return { respuesta: DEFAULT, quick: ['¿Qué es Pumas?', 'Cómo donar', 'Ser voluntario'] };

    var palabrasTexto = texto.split(' ').filter(function (w) { return w.length > 1; });
    var mejor = null;
    var mejorScore = 0;

    KB.forEach(function (entrada) {
      var score = 0;
      entrada.keywords.forEach(function (kw) {
        var kwN = normalizar(kw);
        var esFrase = kwN.indexOf(' ') !== -1;

        // 1. Coincidencia exacta de la keyword normalizada en el texto
        if (texto.indexOf(kwN) !== -1) {
          if (esFrase) {
            // Las frases son MUY específicas (ej: "donar ropa", "donde queda")
            score += kwN.split(' ').length * 6 + 10;
          } else if (kwN.length >= 6) {
            // Palabra sustantiva larga (cooperativa, jardin, voluntario, insumos)
            score += 8;
          } else {
            // Palabra corta o verbo genérico (donar, hola, casa)
            score += 4;
          }
        }

        // 2. Matching por raíz: solo para palabras largas (>= 5 chars)
        //    y solo coincidencia EXACTA de raíz (sin prefix-match suelto)
        if (!esFrase && kwN.length >= 5) {
          var kwRaiz = raiz(kwN);
          if (kwRaiz.length >= 4) {
            palabrasTexto.forEach(function (palabra) {
              if (palabra.length >= 5) {
                var palRaiz = raiz(palabra);
                if (palRaiz.length >= 4 && palRaiz === kwRaiz) {
                  score += 3;
                }
              }
            });
          }
        }
      });
      if (score > mejorScore) {
        mejorScore = score;
        mejor = entrada;
      }
    });

    if (mejor && mejorScore > 0) {
      return mejor;
    }
    return { respuesta: DEFAULT, quick: ['¿Qué es Pumas?', 'Cómo donar', 'Ser voluntario', 'Contacto'] };
  }

  // ============ UI DEL CHAT ============
  var fab, chat, body, input, sendBtn, greeting, greetingTimer;
  var conversacionIniciada = false;

  function crearHTML() {
    // FAB (botón flotante)
    fab = document.createElement('button');
    fab.id = 'lumi-fab';
    fab.setAttribute('aria-label', 'Abrir asistente Lumi');
    fab.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 2.99.97 4.29L2 22l5.71-.97C9.01 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.3 0-2.55-.27-3.71-.74l-.27-.11-3.4.58.58-3.4-.11-.27C4.27 14.55 4 13.3 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8zm3.5-9.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm-7 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm3.5 6c-1.84 0-3.41-1.13-4.06-2.74h8.12c-.65 1.61-2.22 2.74-4.06 2.74z"/></svg>';
    document.body.appendChild(fab);

    // Saludo flotante
    greeting = document.createElement('div');
    greeting.id = 'lumi-greeting';
    greeting.innerHTML = '👋 ¡Hola! Soy <strong>Lumi</strong>. ¿Te ayudo?';
    document.body.appendChild(greeting);

    // Ventana de chat
    chat = document.createElement('div');
    chat.id = 'lumi-chat';
    chat.innerHTML = ''
      + '<div class="lumi-header">'
      + '  <div class="lumi-avatar">✨</div>'
      + '  <div class="lumi-header-info">'
      + '    <h3>Lumi</h3>'
      + '    <div class="lumi-status">Asistente de Pumas del Sur</div>'
      + '  </div>'
      + '  <button id="lumi-close" aria-label="Cerrar">×</button>'
      + '</div>'
      + '<div class="lumi-body" id="lumi-body"></div>'
      + '<div class="lumi-quick" id="lumi-quick"></div>'
      + '<div class="lumi-input-wrap">'
      + '  <input type="text" id="lumi-input" placeholder="Escribí tu pregunta..." autocomplete="off">'
      + '  <button id="lumi-send" aria-label="Enviar"><svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg></button>'
      + '</div>'
      + '<div class="lumi-footer">Asistente con cariño por <strong>Lumi</strong> · Pumas del Sur</div>';
    document.body.appendChild(chat);

    body = document.getElementById('lumi-body');
    input = document.getElementById('lumi-input');
    sendBtn = document.getElementById('lumi-send');

    // Eventos
    fab.addEventListener('click', abrir);
    document.getElementById('lumi-close').addEventListener('click', cerrar);
    sendBtn.addEventListener('click', enviar);
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') enviar();
    });

    // Saludo inicial (solo en desktop, después de 3.5s)
    setTimeout(function () {
      if (!chat.classList.contains('open') && window.innerWidth > 768) {
        greeting.classList.add('show');
        setTimeout(function () { greeting.classList.remove('show'); }, 6000);
      }
    }, 3500);

    // Click en el saludo abre el chat
    greeting.addEventListener('click', abrir);
  }

  function abrir() {
    chat.classList.add('open');
    greeting.classList.remove('show');
    if (!conversacionIniciada) {
      conversacionIniciada = true;
      setTimeout(function () {
        agregarMensajeBot("¡Hola! 😊 Soy <strong>Lumi</strong>, la asistente de Pumas del Sur. Estoy acá para ayudarte a conocer nuestra labor, cómo donar o cómo sumarte como voluntario. ¿Qué te gustaría saber?");
        setTimeout(function () {
          mostrarQuick(['¿Qué es Pumas?', 'Cómo donar', 'Ser voluntario', 'Contacto']);
        }, 400);
      }, 250);
    }
    setTimeout(function () { input.focus(); }, 300);
  }

  function cerrar() {
    chat.classList.remove('open');
  }

  function agregarMensajeBot(texto, links) {
    var div = document.createElement('div');
    div.className = 'lumi-msg bot';
    // Procesar saltos de línea
    var html = texto.replace(/\n/g, '<br>');
    if (links && links.length) {
      html += '<br><br>';
      links.forEach(function (l) {
        html += '<a href="' + l.url + '" target="_self" style="display:inline-block;margin-top:4px;">→ ' + l.texto + '</a><br>';
      });
    }
    div.innerHTML = html;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }

  function agregarMensajeUsuario(texto) {
    var div = document.createElement('div');
    div.className = 'lumi-msg user';
    div.textContent = texto;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }

  function mostrarTyping() {
    var div = document.createElement('div');
    div.className = 'lumi-typing';
    div.id = 'lumi-typing-indicator';
    div.innerHTML = '<span></span><span></span><span></span>';
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }

  function ocultarTyping() {
    var t = document.getElementById('lumi-typing-indicator');
    if (t) t.remove();
  }

  function mostrarQuick(opciones) {
    var cont = document.getElementById('lumi-quick');
    cont.innerHTML = '';
    opciones.forEach(function (op) {
      var btn = document.createElement('button');
      btn.className = 'lumi-quick-btn';
      btn.textContent = op;
      btn.addEventListener('click', function () {
        input.value = op;
        enviar();
      });
      cont.appendChild(btn);
    });
  }

  function limpiarQuick() {
    document.getElementById('lumi-quick').innerHTML = '';
  }

  function enviar() {
    var texto = input.value.trim();
    if (!texto) return;

    agregarMensajeUsuario(texto);
    input.value = '';
    limpiarQuick();
    mostrarTyping();

    // Simular "pensando" un toque
    setTimeout(function () {
      ocultarTyping();
      var result = encontrarRespuesta(texto);
      agregarMensajeBot(result.respuesta, result.links);
      if (result.quick && result.quick.length) {
        setTimeout(function () { mostrarQuick(result.quick); }, 300);
      }
    }, 600 + Math.random() * 400);
  }

  // Inicializar
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', crearHTML);
  } else {
    crearHTML();
  }
})();
