import './inicio.css'

export default function Inicio() {
  return (
    <main className="pagina">
      <section className="contenedor tarjeta inicio" aria-labelledby="titulo-inicio">
        <div className="inicio-presentacion">
          <h1 id="titulo-inicio" className="titulo">¿Quieres abrir una ferretería?</h1>
          <p className="texto">
            Responde unas preguntas sobre tu negocio y recibe una sugerencia concreta por cada respuesta. No necesitas crear una cuenta.
          </p>
          <a className="boton" href="/encuesta">Responder la encuesta</a>
        </div>

        <figure className="inicio-ejemplo">
          <figcaption>Ejemplo</figcaption>
          <p className="etiqueta">¿Dónde planeas ubicar la ferretería?</p>
          <p className="inicio-respuesta">Zona residencial</p>
          <p className="mensaje">
            <strong>Sugerencia:</strong> Enfoca el surtido en mantenimiento y mejoras domésticas.
          </p>
        </figure>

        <p className="inicio-admin">
          ¿Administras la encuesta? <a href="/admin">Entra para editar las preguntas</a>.
        </p>
      </section>
    </main>
  )
}
