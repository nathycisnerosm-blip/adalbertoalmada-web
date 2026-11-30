<?php
if (!defined('ABSPATH')) exit;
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
  ]
 }
]
JSON
, true);
