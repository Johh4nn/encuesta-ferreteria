import Navegacion from './Navegacion'
import Admin from './pages/Admin'
import Encuesta from './pages/Encuesta'
import Inicio from './pages/Inicio'

function Pagina({ ruta }: { ruta: string }) {
  switch (ruta) {
    case '/admin':
      return <Admin />
    case '/encuesta':
      return <Encuesta />
    default:
      return <Inicio />
  }
}

function App() {
  // Acepta también la ruta con barra final, como /admin/.
  const ruta = window.location.pathname.replace(/\/+$/, '') || '/'

  return (
    <>
      <Navegacion actual={ruta} />
      <Pagina ruta={ruta} />
    </>
  )
}

export default App
