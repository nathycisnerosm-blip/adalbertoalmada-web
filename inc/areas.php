<?php
if (!defined('ABSPATH')) exit;
// Datos de las áreas de práctica (portada, listado y una página por especialidad).
return json_decode(<<<'JSON'
[
 {
  "id": "laboral",
  "icon": "laboral",
  "title": "Derecho laboral",
  "short": "Despidos, indemnizaciones, trabajo no registrado y reclamos contra el empleador.",
  "intro": "Asesoramiento y defensa del trabajador frente a situaciones de incumplimiento, desde la negociación hasta el juicio.",
  "items": [
   "Despidos con y sin causa e indemnizaciones",
   "Trabajo no registrado o mal registrado",
   "Diferencias salariales, horas extras y liquidación final",
   "Modificación de condiciones de trabajo y suspensiones",
   "Discriminación y acoso laboral",
   "Intercambio telegráfico y negociación con el empleador"
  ],
  "slug": "derecho-laboral",
  "cat": "",
  "seo_title": "Abogado laboral en CABA | Adalberto Almada",
  "seo_desc": "Abogado laboral en la Ciudad de Buenos Aires. Despidos, indemnizaciones, trabajo no registrado y reclamos al empleador. Consultá por WhatsApp.",
  "h1": "Abogado laboral en Buenos Aires: despidos, indemnizaciones y trabajo no registrado",
  "sections": [
   [
    "Cuándo conviene consultar",
    [
     "Si te despidieron, no te pagaron lo que corresponde o tu trabajo no está registrado como debería, conviene consultar cuanto antes. Los reclamos laborales tienen plazos y el intercambio de comunicaciones con el empleador, como telegramas o cartas documento, puede ser determinante.",
     "También es importante antes de firmar una renuncia, un acuerdo o una liquidación final: una vez firmados, suelen ser difíciles de revertir."
    ]
   ],
   [
    "Cómo trabajo",
    [
     "Primero reviso tu situación y la documentación disponible: recibos de sueldo, mensajes, contrato, telegramas o cualquier prueba de la relación laboral. Después te explico qué derechos están en juego, qué plazos corren y qué opciones existen: negociar un acuerdo, iniciar un reclamo administrativo o ir a la vía judicial."
    ]
   ]
  ],
  "faq": [
   [
    "¿Qué hago si me despidieron?",
    "Conservá toda la documentación (recibos, mensajes, telegrama o carta documento) y no firmes renuncias ni acuerdos sin asesoramiento. Consultá cuanto antes, porque hay plazos para reclamar."
   ],
   [
    "¿Puedo reclamar si trabajo sin estar registrado?",
    "Sí. La falta de registro, o el registro incorrecto de la fecha de ingreso o del sueldo, puede reclamarse. Mensajes, transferencias, fotos o testigos sirven para acreditar la relación laboral."
   ],
   [
    "¿Cuánto tiempo tengo para reclamar?",
    "En términos generales, los créditos laborales prescriben a los dos años, pero cada caso tiene particularidades. Por eso conviene consultar sin demora."
   ]
  ]
 },
 {
  "id": "art",
  "icon": "art",
  "title": "ART y accidentes de trabajo",
  "short": "Accidentes en el trabajo o en el trayecto, denuncias, rechazos y reclamos ante la ART.",
  "intro": "Acompañamiento desde la denuncia del accidente hasta el reclamo de las prestaciones y la indemnización que correspondan.",
  "items": [
   "Accidentes en el lugar de trabajo y accidentes in itinere",
   "Denuncia ante la ART y seguimiento de las prestaciones médicas",
   "Rechazo del siniestro o alta médica anticipada",
   "Trámite ante las Comisiones Médicas",
   "Reclamo de indemnizaciones por incapacidad"
  ],
  "slug": "art-accidentes-de-trabajo",
  "cat": "art-y-accidentes",
  "seo_title": "Abogado de ART y accidentes de trabajo | Adalberto Almada",
  "seo_desc": "Abogado en CABA para accidentes de trabajo e in itinere, rechazos de la ART, altas anticipadas y reclamos ante Comisiones Médicas. Consultá por WhatsApp.",
  "h1": "Abogado por accidentes de trabajo y reclamos a la ART en Buenos Aires",
  "sections": [
   [
    "Qué cubre la ART",
    [
     "Los accidentes ocurridos en el trabajo, o en el trayecto entre el domicilio y el lugar de trabajo (in itinere), deben ser atendidos por la ART de tu empleador. La aseguradora está obligada a brindar asistencia médica, estudios, medicamentos y rehabilitación y, según el caso, prestaciones dinerarias."
    ]
   ],
   [
    "Problemas frecuentes",
    [
     "Rechazo del siniestro, alta médica anticipada, demoras o falta de atención, incapacidad subvaluada o un empleador que no hizo la denuncia. En todos estos casos hay herramientas para reclamar, pero los tiempos importan."
    ]
   ],
   [
    "Cómo es el trámite",
    [
     "En muchos casos el reclamo debe pasar primero por una instancia administrativa ante las Comisiones Médicas, antes de llegar a la Justicia. Te acompaño en cada etapa: la denuncia, la reunión de prueba médica, el trámite administrativo y, si corresponde, el reclamo judicial de la indemnización."
    ]
   ]
  ],
  "faq": [
   [
    "¿Qué hago si tuve un accidente en el trabajo?",
    "Avisá a tu empleador de inmediato, pedí atención médica y guardá toda la documentación: denuncia, certificados, estudios y comunicaciones. Si el empleador no denuncia, podés hacerlo vos ante la ART."
   ],
   [
    "¿La ART rechazó mi accidente, qué puedo hacer?",
    "El rechazo puede cuestionarse. Conviene reunir la prueba médica y laboral y consultar cuanto antes, porque el reclamo suele tener una instancia administrativa previa y plazos de prescripción."
   ],
   [
    "¿Se cubre un accidente en el camino al trabajo?",
    "Sí, el accidente in itinere puede estar cubierto, siempre que el trayecto no se haya interrumpido o alterado por motivos ajenos al trabajo."
   ]
  ]
 },
 {
  "id": "enfermedades-profesionales",
  "icon": "enfermedad",
  "title": "Enfermedades profesionales",
  "short": "Patologías vinculadas con la tarea: reconocimiento, cobertura e indemnización.",
  "intro": "Reclamos por dolencias que se desarrollan por las condiciones o los agentes de riesgo propios del trabajo.",
  "items": [
   "Hipoacusia, lesiones de columna o por movimientos repetitivos",
   "Afecciones respiratorias, de piel y otras vinculadas con la actividad",
   "Rechazo de la ART por enfermedad “inculpable” o preexistente",
   "Reunión de prueba médica y laboral",
   "Reclamo de cobertura e indemnización"
  ],
  "slug": "enfermedades-profesionales",
  "cat": "enfermedades-profesionales",
  "seo_title": "Enfermedades profesionales y ART | Adalberto Almada",
  "seo_desc": "Reclamos por enfermedades profesionales: hipoacusia, columna, problemas respiratorios y más. Rechazos de la ART e indemnizaciones. Abogado en Buenos Aires.",
  "h1": "Abogado por enfermedades profesionales y rechazos de la ART",
  "sections": [
   [
    "Qué es una enfermedad profesional",
    [
     "Es una dolencia causada por las condiciones o los agentes de riesgo propios del trabajo, como el ruido, las posturas forzadas, los movimientos repetitivos o la exposición a sustancias. Algunas figuran en un listado oficial y otras pueden reconocerse cuando se demuestra su relación con la tarea."
    ]
   ],
   [
    "Por qué suelen ser rechazadas",
    [
     "Es frecuente que la aseguradora considere la dolencia “inculpable”, degenerativa o preexistente. En estos casos la prueba médica y laboral es decisiva: puesto, tareas, antigüedad, tiempo de exposición e historia clínica."
    ]
   ],
   [
    "Cómo trabajo",
    [
     "Analizo tu historia laboral y médica, te indico qué prueba conviene reunir y qué trámite corresponde ante la ART y las Comisiones Médicas. Si hace falta, continúo con el reclamo judicial de la cobertura y la indemnización."
    ]
   ]
  ],
  "faq": [
   [
    "¿Qué enfermedades pueden estar cubiertas?",
    "Por ejemplo hipoacusia, lesiones de columna u otras por esfuerzos repetitivos, afecciones respiratorias o de piel. Lo importante es poder demostrar la relación entre la dolencia y el trabajo."
   ],
   [
    "¿Puedo reclamar si ya no trabajo en esa empresa?",
    "En muchos casos sí. Una enfermedad profesional puede manifestarse o diagnosticarse después de dejar el puesto. Conviene consultar para analizar fechas y plazos."
   ],
   [
    "¿Qué prueba necesito?",
    "Historia clínica, estudios, certificados médicos, descripción de tus tareas y puesto, y cualquier constancia de las condiciones de trabajo. En la consulta se define qué falta reunir."
   ]
  ]
 },
 {
  "id": "salud",
  "icon": "salud",
  "title": "Derecho de la salud",
  "short": "Reclamos ante obras sociales y prepagas por negativas de cobertura.",
  "intro": "Defensa del derecho a recibir los tratamientos, medicamentos y prestaciones que indica el médico tratante.",
  "items": [
   "Negativa o demora en tratamientos, medicamentos o cirugías",
   "Internaciones, estudios y prestaciones de rehabilitación",
   "Prestaciones por discapacidad",
   "Reclamos administrativos y ante la Superintendencia de Servicios de Salud",
   "Reintegros y aumentos de cuota"
  ],
  "slug": "derecho-de-la-salud",
  "cat": "salud-y-amparos",
  "seo_title": "Reclamos a obras sociales y prepagas | Adalberto Almada",
  "seo_desc": "Abogado en CABA para reclamos a obras sociales y prepagas por negativas de cobertura de tratamientos, medicamentos, cirugías y discapacidad.",
  "h1": "Abogado de derecho de la salud: reclamos a obras sociales y prepagas",
  "sections": [
   [
    "Qué podés reclamar",
    [
     "Tu obra social o prepaga debe cubrir las prestaciones que indica tu médico tratante dentro del marco legal vigente, que incluye el Programa Médico Obligatorio y las normas que protegen a las personas con discapacidad. Ante una negativa o una demora hay vías de reclamo."
    ]
   ],
   [
    "Cómo se reclama",
    [
     "Se empieza documentando el pedido y la negativa por escrito, y se presenta un reclamo formal ante la obra social o prepaga. Si no hay respuesta, puede reclamarse ante la Superintendencia de Servicios de Salud. Cuando esperar pone en riesgo tu salud, se evalúa un amparo con medida cautelar."
    ]
   ],
   [
    "Qué casos atiendo",
    [
     "Medicamentos, tratamientos, cirugías, internaciones, estudios, rehabilitación, prestaciones por discapacidad, reintegros y aumentos de cuota."
    ]
   ]
  ],
  "faq": [
   [
    "¿Qué hago si rechazan un medicamento o tratamiento?",
    "Pedí la negativa por escrito, conservá la indicación del médico tratante con su fundamento y hacé el reclamo formal. Si hay urgencia, consultá para evaluar un amparo."
   ],
   [
    "¿Necesito una orden médica para reclamar?",
    "Sí, la indicación del médico tratante con diagnóstico y fundamento es la base del reclamo. Cuanto más detallada, mejor."
   ],
   [
    "¿Puedo pedir reintegro si pagué de mi bolsillo?",
    "En algunos casos sí. Guardá todas las facturas y comprobantes y la constancia de la negativa, y consultá para analizar la situación."
   ]
  ]
 },
 {
  "id": "amparos",
  "icon": "amparo",
  "title": "Amparos",
  "short": "Acciones judiciales rápidas y medidas cautelares cuando hay urgencia.",
  "intro": "Cuando esperar puede poner en riesgo la salud o un derecho fundamental, el amparo es una vía rápida para pedir una solución inmediata.",
  "items": [
   "Amparos de salud contra obras sociales y prepagas",
   "Medidas cautelares para que la cobertura se otorgue mientras el juicio avanza",
   "Reclamos por derechos fundamentales afectados de forma urgente",
   "Análisis previo de la viabilidad del caso"
  ],
  "slug": "amparos-de-salud",
  "cat": "salud-y-amparos",
  "seo_title": "Amparos de salud en Buenos Aires | Adalberto Almada",
  "seo_desc": "Amparo de salud en Buenos Aires: cuándo corresponde, qué documentación reunir y cómo se pide una medida cautelar para que te cubran el tratamiento.",
  "h1": "Amparo de salud en Buenos Aires: cuándo corresponde y cómo se tramita",
  "sections": [
   [
    "Qué es un amparo",
    [
     "Es una acción judicial rápida para proteger un derecho fundamental, como la salud, cuando existe una amenaza actual o inminente y no hay otra vía igual de efectiva."
    ]
   ],
   [
    "Cuándo conviene",
    [
     "Cuando la negativa o la demora de la cobertura puede agravar tu salud: medicamentos, cirugías, internaciones, rehabilitación o tratamientos vinculados con una discapacidad. Antes de iniciarlo se analiza la viabilidad del caso."
    ]
   ],
   [
    "Medida cautelar",
    [
     "Dentro del amparo puede pedirse que el juez ordene la cobertura de manera provisoria mientras el juicio avanza, para que no se interrumpa el tratamiento."
    ]
   ],
   [
    "Documentación que conviene reunir",
    [
     "Indicación médica con diagnóstico y fundamento, la negativa por escrito o los reclamos enviados, constancia de afiliación, estudios e historia clínica."
    ]
   ]
  ],
  "faq": [
   [
    "¿Cuánto demora un amparo de salud?",
    "Es un proceso más rápido que un juicio ordinario, pero los tiempos dependen del caso y del juzgado. Cuando hay urgencia se solicita una medida cautelar."
   ],
   [
    "¿Hace falta reclamar antes a la obra social o prepaga?",
    "Por lo general conviene documentar el reclamo previo y la negativa. El análisis depende de cada caso y de la urgencia."
   ],
   [
    "¿Cómo empiezo?",
    "Escribime por WhatsApp con la indicación médica y la negativa, y te digo qué opciones hay y qué falta reunir."
   ]
  ]
 },
 {
  "id": "digital",
  "icon": "digital",
  "title": "Derecho Digital, Privacidad y Nuevas Tecnologías",
  "short": "Asesoramiento jurídico en protección de datos personales, privacidad y defensa de los derechos fundamentales en entornos digitales.",
  "intro": "Asesoramiento jurídico en protección de datos personales, privacidad y defensa de los derechos fundamentales en entornos digitales.",
  "items": [
   "Protección de datos personales",
   "Privacidad y derechos fundamentales en entornos digitales",
   "Intimidad del trabajador frente a las nuevas tecnologías",
   "Sistemas de vigilancia y control empresarial",
   "Inteligencia artificial y tratamiento automatizado de datos"
  ],
  "slug": "derecho-digital",
  "cat": "derecho-digital",
  "seo_title": "Derecho digital y privacidad | Adalberto Almada",
  "seo_desc": "Asesoramiento jurídico en protección de datos personales, privacidad y derechos fundamentales en entornos digitales.",
  "h1": "Derecho Digital, Privacidad y Nuevas Tecnologías",
  "sections": [
   [
    "Privacidad en el trabajo",
    [
     "Especial atención a la protección de la intimidad del trabajador frente a las nuevas tecnologías, los sistemas de vigilancia y control empresarial, la inteligencia artificial y el tratamiento automatizado de datos."
    ]
   ],
   [
    "Frente a los nuevos desafíos",
    [
     "Defensa de la dignidad, la libertad y la privacidad frente a los nuevos desafíos tecnológicos."
    ]
   ]
  ],
  "faq": []
 }
]
JSON
, true);
