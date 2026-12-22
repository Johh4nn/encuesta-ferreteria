import { useCallback, useEffect, useState } from 'react'
import { crearPregunta, editarPregunta, ErrorApi, listarPreguntas } from './api'
import FormularioPregunta from './FormularioPregunta'
import ListaPreguntas from './ListaPreguntas'
import type { DatosPregunta, EstadoPregunta, Pregunta } from './tipos'

interface Props {
  token: string
  alVencerSesion: (mensaje: string) => void
}

export default function PanelPreguntas({ token, alVencerSesion }: Props) {
  const [preguntas, setPreguntas] = useState<Pregunta[] | null>(null)
  const [formulario, setFormulario] = useState<{ pregunta?: Pregunta } | null>(null)
  const [ocupada, setOcupada] = useState<number | null>(null)
  const [error, setError] = useState('')
  const [exito, setExito] = useState('')

  const mostrarError = useCallback((fallo: ErrorApi) => {
    if (fallo.estado === 401) alVencerSesion(fallo.message)
    else setError(fallo.message)
  }, [alVencerSesion])

  const cargar = useCallback(() => {
    listarPreguntas(token).then(setPreguntas).catch(mostrarError)
  }, [token, mostrarError])

  useEffect(cargar, [cargar])

  function reintentar() {
    setError('')
    cargar()
  }

  async function guardar(datos: DatosPregunta) {
    const editada = formulario?.pregunta
    try {
      const guardada = editada
        ? await editarPregunta(token, editada.id, datos)
        : await crearPregunta(token, datos)
      setPreguntas((actuales) =>
        editada
          ? (actuales ?? []).map((p) => (p.id === guardada.id ? guardada : p))
          : [...(actuales ?? []), guardada],
      )
      setFormulario(null)
      setExito(editada ? 'Cambios guardados.' : 'Pregunta creada.')
    } catch (fallo) {
      if ((fallo as ErrorApi).estado === 401) alVencerSesion((fallo as ErrorApi).message)
      else throw fallo
    }
  }

  async function cambiarEstado(pregunta: Pregunta, cambio: EstadoPregunta) {
    setOcupada(pregunta.id)
    setError('')
    setExito('')
    try {
      const guardada = await editarPregunta(token, pregunta.id, cambio)
      setPreguntas((actuales) => (actuales ?? []).map((p) => (p.id === guardada.id ? guardada : p)))
      if (cambio.activa !== undefined) setExito(cambio.activa ? 'Pregunta activada.' : 'Pregunta desactivada. Sus respuestas se conservan.')
      else setExito(cambio.obligatoria ? 'La pregunta ahora es obligatoria.' : 'La pregunta ahora es opcional.')
    } catch (fallo) {
      mostrarError(fallo as ErrorApi)
    } finally {
      setOcupada(null)
    }
  }

  function abrirFormulario(pregunta?: Pregunta) {
    setError('')
    setExito('')
    setFormulario({ pregunta })
  }

  if (formulario) {
    return <FormularioPregunta pregunta={formulario.pregunta} alGuardar={guardar} alCancelar={() => setFormulario(null)} />
  }

  return (
    <>
      <div className="admin-barra">
        <h2 className="admin-subtitulo">Preguntas</h2>
        <button className="boton" type="button" onClick={() => abrirFormulario()} disabled={!preguntas}>Nueva pregunta</button>
      </div>
      <div role="status">{exito && <p className="mensaje mensaje-exito">{exito}</p>}</div>
      {error && <p className="mensaje mensaje-error" role="alert">{error}</p>}
      {preguntas ? (
        <ListaPreguntas preguntas={preguntas} ocupada={ocupada} alCambiarEstado={cambiarEstado} alEditar={abrirFormulario} />
      ) : error ? (
        <button className="boton boton-secundario" type="button" onClick={reintentar}>Reintentar</button>
      ) : (
        <p className="texto">Cargando preguntas…</p>
      )}
    </>
  )
}
