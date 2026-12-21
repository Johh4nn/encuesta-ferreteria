import Admin from './pages/Admin'
import Encuesta from './pages/Encuesta'

function App() {
  switch (window.location.pathname) {
    case '/admin':
      return <Admin />
    case '/encuesta':
      return <Encuesta />
    default:
      return <main>Encuesta para abrir una ferretería</main>
  }
}

export default App
