import { useEffect, useState } from 'react'

interface Opcion {
  id: number
  texto: string
  sugerencia: string
}

interface Pregunta {
  id: number
  texto: string
  tipo: 'opcion' | 'texto'
  sugerencia: string | null
  obligatoria: boolean
  activa?: boolean
  opciones: Opcion[]
}

interface RespuestaApi {
  id: number
}

interface ErrorApi {
  message?: string
  errors?: Record<string, string[]>
}

type RespuestaEnvio =
  | { pregunta_id: number; opcion_id: number }
  | { pregunta_id: number; valor: string }

export default function Encuesta() {
  const [preguntas, setPreguntas] = useState<Pregunta[]>([])
  const [selecciones, setSelecciones] = useState<Record<number, number | string>>({})
  const [cargandoPreguntas, setCargandoPreguntas] = useState(true)
  const [enviando, setEnviando] = useState(false)
  const [error, setError] = useState('')
  const [confirmacion, setConfirmacion] = useState('')

  useEffect(() => {
    const controlador = new AbortController()

    async function cargarPreguntas() {
      setCargandoPreguntas(true)
      setError('')

      try {
        const respuesta = await fetch('/api/preguntas', {
          signal: controlador.signal,
        })

        if (!respuesta.ok) {
          throw new Error('No fue posible cargar las preguntas.')
        }

        const datos = await respuesta.json() as Pregunta[]
        setPreguntas(datos.filter((pregunta) => pregunta.activa !== false))
      } catch (excepcion) {
        if (excepcion instanceof DOMException && excepcion.name === 'AbortError') {
          return
        }

        setError('No fue posible conectar con la encuesta. Verifica que la API esté disponible e intenta nuevamente.')
      } finally {
        if (!controlador.signal.aborted) {
          setCargandoPreguntas(false)
        }
      }
    }

    void cargarPreguntas()

    return () => controlador.abort()
  }, [])

  function seleccionarOpcion(preguntaId: number, opcionId: number) {
    setSelecciones((actuales) => ({
      ...actuales,
      [preguntaId]: opcionId,
    }))
    setError('')
    setConfirmacion('')
  }

  function escribirRespuesta(preguntaId: number, valor: string) {
    setSelecciones((actuales) => ({
      ...actuales,
      [preguntaId]: valor,
    }))
    setError('')
    setConfirmacion('')
  }

  async function enviarRespuestas(evento: React.FormEvent<HTMLFormElement>) {
    evento.preventDefault()
    setEnviando(true)
    setError('')
    setConfirmacion('')

    const respuestas = preguntas.flatMap((pregunta): RespuestaEnvio[] => {
      const seleccion = selecciones[pregunta.id]

      if (pregunta.tipo === 'opcion') {
        return typeof seleccion === 'number'
          ? [{ pregunta_id: pregunta.id, opcion_id: seleccion }]
          : []
      }

      if (typeof seleccion === 'string' && seleccion.trim() !== '') {
        return [{ pregunta_id: pregunta.id, valor: seleccion }]
      }

      return []
    })

    try {
      const respuesta = await fetch('/api/envios', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({ respuestas }),
      })

      const datos = await respuesta.json() as RespuestaApi | ErrorApi

      if (!respuesta.ok) {
        const datosError = datos as ErrorApi
        const mensajes = datosError.errors
          ? Object.values(datosError.errors).flat()
          : []

        setError(mensajes.length > 0
          ? mensajes.join(' ')
          : datosError.message ?? 'No fue posible enviar la encuesta. Revisa las respuestas e intenta nuevamente.')
        return
      }

      const resultado = datos as RespuestaApi
      setConfirmacion(`Encuesta enviada correctamente. Número de envío: ${resultado.id}`)
    } catch {
      setError('No fue posible conectar con la API. Verifica que el servicio esté disponible e intenta nuevamente.')
    } finally {
      setEnviando(false)
    }
  }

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

        {cargandoPreguntas && (
          <p className="texto" role="status">Cargando preguntas...</p>
        )}

        {!cargandoPreguntas && error && (
          <p className="mensaje mensaje-error" role="alert">{error}</p>
        )}

        {!cargandoPreguntas && !error && confirmacion && (
          <p className="mensaje mensaje-exito" role="status">{confirmacion}</p>
        )}

        {!cargandoPreguntas && !error && preguntas.length === 0 && (
          <p className="texto">No hay preguntas activas disponibles.</p>
        )}

        {!cargandoPreguntas && preguntas.length > 0 && (
          <form onSubmit={enviarRespuestas}>
            <ol className="lista">
              {preguntas.map((pregunta, indice) => {
                const seleccion = selecciones[pregunta.id]
                const opcionSeleccionada = pregunta.tipo === 'opcion' && typeof seleccion === 'number'
                  ? pregunta.opciones.find((opcion) => opcion.id === seleccion)
                  : undefined

                return (
                  <li key={pregunta.id}>
                    <p className="texto" aria-live="polite">
                      Pregunta {indice + 1} de {preguntas.length}
                    </p>
                    <fieldset>
                      <legend className="etiqueta">
                        {pregunta.texto}
                        {pregunta.obligatoria && (
                          <span className="requerido" aria-label="Pregunta obligatoria"> *</span>
                        )}
                      </legend>

                      {pregunta.tipo === 'opcion' ? (
                        <div>
                          {pregunta.opciones.map((opcion) => (
                            <label key={opcion.id} className="texto">
                              <input
                                type="radio"
                                name={`pregunta-${pregunta.id}`}
                                value={opcion.id}
                                checked={seleccion === opcion.id}
                                onChange={() => seleccionarOpcion(pregunta.id, opcion.id)}
                              />{' '}
                              {opcion.texto}
                            </label>
                          ))}

                          {opcionSeleccionada && opcionSeleccionada.sugerencia && (
                            <p className="mensaje" role="status">
                              <strong>Sugerencia:</strong> {opcionSeleccionada.sugerencia}
                            </p>
                          )}
                        </div>
                      ) : (
                        <div>
                          <label className="solo-lectura" htmlFor={`pregunta-${pregunta.id}`}>
                            {pregunta.texto}
                          </label>
                          <textarea
                            id={`pregunta-${pregunta.id}`}
                            className="campo"
                            rows={4}
                            maxLength={500}
                            value={typeof seleccion === 'string' ? seleccion : ''}
                            onChange={(evento) => escribirRespuesta(pregunta.id, evento.target.value)}
                          />
                          <p className="texto">
                            {typeof seleccion === 'string' ? seleccion.length : 0} / 500
                          </p>
                          {pregunta.sugerencia && (
                            <p className="mensaje" role="status">
                              <strong>Sugerencia:</strong> {pregunta.sugerencia}
                            </p>
                          )}
                        </div>
                      )}
                    </fieldset>
                  </li>
                )
              })}
            </ol>

            {error && <p className="mensaje mensaje-error" role="alert">{error}</p>}

            <button className="boton" type="submit" disabled={enviando}>
              {enviando ? 'Enviando...' : 'Enviar respuestas'}
            </button>
          </form>
        )}
      </section>
    </main>
  )
}
