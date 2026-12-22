import Admin from './pages/Admin'
import Encuesta from './pages/Encuesta'

function App() {
  switch (window.location.pathname) {
    case '/admin':
      return <Admin />
    case '/encuesta':
      return <Encuesta />
    default:
      return (
        <main className="pagina">
          <section className="contenedor tarjeta">
            <h1 className="titulo">Encuesta para abrir una ferretería</h1>
          </section>
        </main>
      )
  }
}

export default App
