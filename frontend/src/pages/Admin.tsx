export default function Admin() {
  return (
    <main className="pagina">
      <section className="contenedor tarjeta" aria-labelledby="titulo-admin">
        <header className="encabezado">
          <span className="marca" aria-hidden="true">F</span>
          <div>
            <h1 id="titulo-admin" className="titulo">Administración</h1>
            <p className="subtitulo">Configura la encuesta de la ferretería.</p>
          </div>
        </header>
        <p className="texto">Panel de administración.</p>
      </section>
    </main>
  )
}
