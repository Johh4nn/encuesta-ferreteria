import { useCallback, useState } from 'react'
import '../admin/admin.css'
import InicioSesion from '../admin/InicioSesion'
import PanelPreguntas from '../admin/PanelPreguntas'
import { borrarToken, guardarToken, leerToken } from '../admin/sesion'

export default function Admin() {
  const [token, setToken] = useState(leerToken)
  const [aviso, setAviso] = useState('')

  function entrar(nuevo: string) {
    guardarToken(nuevo)
    setAviso('')
    setToken(nuevo)
  }

  const salir = useCallback((mensaje = '') => {
    borrarToken()
    setAviso(mensaje)
    setToken(null)
  }, [])

  return (
    <main className="pagina">
      <section className="contenedor tarjeta" aria-labelledby="titulo-admin">
        <header className="encabezado">
          <span className="marca" aria-hidden="true">F</span>
          <div>
            <h1 id="titulo-admin" className="titulo">Administración</h1>
            <p className="subtitulo">Configura la encuesta de la ferretería.</p>
          </div>
          {token && (
            <button className="boton boton-secundario admin-salir" type="button" onClick={() => salir()}>Cerrar sesión</button>
          )}
        </header>
        {aviso && <p className="mensaje mensaje-error" role="alert">{aviso}</p>}
        {token ? <PanelPreguntas token={token} alVencerSesion={salir} /> : <InicioSesion alEntrar={entrar} />}
      </section>
    </main>
  )
}
