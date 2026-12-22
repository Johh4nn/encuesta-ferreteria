import { useEffect, useRef, useState, type FormEvent } from 'react'
import { ErrorApi, type ErroresCampo } from './api'
import Campo from './Campo'
import Interruptor from './Interruptor'
import type { DatosPregunta, Pregunta, TipoPregunta } from './tipos'

interface OpcionEditable {
  clave: number
  id?: number
  texto: string
  sugerencia: string
}

interface Props {
  /** Sin pregunta, el formulario crea una nueva. */
  pregunta?: Pregunta
  alGuardar: (datos: DatosPregunta) => Promise<void>
  alCancelar: () => void
}

let ultimaClave = 0
const opcionVacia = (): OpcionEditable => ({ clave: ++ultimaClave, texto: '', sugerencia: '' })

export default function FormularioPregunta({ pregunta, alGuardar, alCancelar }: Props) {
  const [texto, setTexto] = useState(pregunta?.texto ?? '')
  const [tipo, setTipo] = useState<TipoPregunta>(pregunta?.tipo ?? 'opcion')
  const [sugerencia, setSugerencia] = useState(pregunta?.sugerencia ?? '')
  const [activa, setActiva] = useState(pregunta?.activa ?? true)
  const [obligatoria, setObligatoria] = useState(pregunta?.obligatoria ?? false)
  const [opciones, setOpciones] = useState<OpcionEditable[]>(() =>
    pregunta?.opciones.length
      ? pregunta.opciones.map(({ id, texto, sugerencia }) => ({ clave: ++ultimaClave, id, texto, sugerencia }))
      : [opcionVacia(), opcionVacia()],
  )
  const [errores, setErrores] = useState<ErroresCampo>({})
  const [mensaje, setMensaje] = useState('')
  const [guardando, setGuardando] = useState(false)
  const titulo = useRef<HTMLHeadingElement>(null)

  useEffect(() => titulo.current?.focus(), [])

  function cambiarOpcion(clave: number, cambios: Partial<OpcionEditable>) {
    setOpciones((actuales) => actuales.map((o) => (o.clave === clave ? { ...o, ...cambios } : o)))
  }

  function quitarOpcion(clave: number) {
    setOpciones((actuales) => actuales.filter((o) => o.clave !== clave))
    // Los errores van por posición; al quitar una fila dejarían de corresponder.
    setErrores({})
  }

  async function enviar(evento: FormEvent) {
    evento.preventDefault()
    setGuardando(true)
    setErrores({})
    setMensaje('')
    try {
      await alGuardar({
        texto,
        tipo,
        activa,
        obligatoria,
        ...(tipo === 'texto'
          ? { sugerencia }
          : { opciones: opciones.map(({ id, texto, sugerencia }) => ({ id, texto, sugerencia })) }),
      })
    } catch (error) {
      const fallo = error as ErrorApi
      setErrores(fallo.errores ?? {})
      setMensaje(fallo.message)
      setGuardando(false)
    }
  }

  const quitaraOpciones = tipo === 'texto' && Boolean(pregunta?.opciones.length)

  return (
    <form className="admin-formulario" onSubmit={enviar} noValidate>
      <h2 className="admin-subtitulo" ref={titulo} tabIndex={-1}>{pregunta ? 'Editar pregunta' : 'Nueva pregunta'}</h2>

      <Campo etiqueta="Pregunta" maximo={255} valor={texto} alCambiar={setTexto} error={errores.texto?.[0]} />

      <fieldset className="admin-grupo">
        <legend className="etiqueta">Tipo de respuesta</legend>
        <label className="admin-radio">
          <input type="radio" name="tipo" checked={tipo === 'opcion'} onChange={() => setTipo('opcion')} />
          Elegir una opción
        </label>
        <label className="admin-radio">
          <input type="radio" name="tipo" checked={tipo === 'texto'} onChange={() => setTipo('texto')} />
          Texto libre
        </label>
        {errores.tipo && <p className="admin-error">{errores.tipo[0]}</p>}
      </fieldset>

      {quitaraOpciones && (
        <p className="mensaje">Al guardar como texto libre se quitarán las opciones de esta pregunta. Las respuestas ya enviadas se conservan.</p>
      )}

      {tipo === 'texto' ? (
        <Campo etiqueta="Sugerencia" multilinea maximo={1000} valor={sugerencia} alCambiar={setSugerencia} error={errores.sugerencia?.[0]} />
      ) : (
        <fieldset className="admin-grupo">
          <legend className="etiqueta">Opciones</legend>
          {errores.opciones && <p className="admin-error">{errores.opciones[0]}</p>}
          {opciones.map((opcion, i) => (
            <div className="admin-opcion" key={opcion.clave}>
              <Campo
                etiqueta={`Opción ${i + 1}`}
                maximo={255}
                valor={opcion.texto}
                alCambiar={(valor) => cambiarOpcion(opcion.clave, { texto: valor })}
                error={(errores[`opciones.${i}.texto`] ?? errores[`opciones.${i}.id`])?.[0]}
              />
              <Campo
                etiqueta={`Sugerencia de la opción ${i + 1}`}
                multilinea
                maximo={1000}
                valor={opcion.sugerencia}
                alCambiar={(valor) => cambiarOpcion(opcion.clave, { sugerencia: valor })}
                error={errores[`opciones.${i}.sugerencia`]?.[0]}
              />
              {opciones.length > 1 && (
                <button type="button" className="boton boton-secundario" onClick={() => quitarOpcion(opcion.clave)}>
                  Quitar<span className="solo-lectura"> opción {i + 1}</span>
                </button>
              )}
            </div>
          ))}
          <button type="button" className="boton boton-secundario" onClick={() => setOpciones([...opciones, opcionVacia()])}>
            Agregar opción
          </button>
        </fieldset>
      )}

      <div className="admin-acciones">
        <Interruptor etiqueta="Activa" marcado={activa} alCambiar={setActiva} />
        <Interruptor etiqueta="Obligatoria" marcado={obligatoria} alCambiar={setObligatoria} />
      </div>

      {mensaje && <p className="mensaje mensaje-error" role="alert">{mensaje}</p>}

      <div className="admin-acciones">
        <button className="boton" type="submit" disabled={guardando}>{guardando ? 'Guardando…' : 'Guardar pregunta'}</button>
        <button className="boton boton-secundario" type="button" onClick={alCancelar} disabled={guardando}>Cancelar</button>
      </div>
    </form>
  )
}
