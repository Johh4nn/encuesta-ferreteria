import { useState, type FormEvent } from 'react'
import { ErrorApi, iniciarSesion, type ErroresCampo } from './api'
import Campo from './Campo'

export default function InicioSesion({ alEntrar }: { alEntrar: (token: string) => void }) {
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [errores, setErrores] = useState<ErroresCampo>({})
  const [mensaje, setMensaje] = useState('')
  const [enviando, setEnviando] = useState(false)

  async function enviar(evento: FormEvent) {
    evento.preventDefault()
    setEnviando(true)
    setErrores({})
    setMensaje('')
    try {
      const { token } = await iniciarSesion(email, password)
      alEntrar(token)
    } catch (error) {
      const fallo = error as ErrorApi
      setErrores(fallo.errores ?? {})
      setMensaje(fallo.message)
      setEnviando(false)
    }
  }

  return (
    <form className="admin-formulario admin-login" onSubmit={enviar} noValidate>
      <h2 className="admin-subtitulo">Iniciar sesión</h2>
      {mensaje && <p className="mensaje mensaje-error" role="alert">{mensaje}</p>}
      <Campo etiqueta="Correo" tipo="email" autoCompletar="username" valor={email} alCambiar={setEmail} error={errores.email?.[0]} />
      <Campo etiqueta="Contraseña" tipo="password" autoCompletar="current-password" valor={password} alCambiar={setPassword} error={errores.password?.[0]} />
      <button className="boton" type="submit" disabled={enviando}>{enviando ? 'Entrando…' : 'Entrar'}</button>
    </form>
  )
}
