export default function Encuesta() {
  return (
    <main className="pagina">
      <section className="contenedor tarjeta" aria-labelledby="titulo-encuesta">
        <header className="encabezado">
          <span className="marca" aria-hidden="true">F</span>
          <div>
            <h1 id="titulo-encuesta" className="titulo">Encuesta</h1>
            <p className="subtitulo">Ayúdanos a preparar tu futura ferretería.</p>
          </div>
        </header>
        <p className="texto">Responde las preguntas disponibles.</p>
      </section>
    </main>
  )
}
