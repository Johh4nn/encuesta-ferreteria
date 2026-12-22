import Interruptor from './Interruptor'
import type { EstadoPregunta, Pregunta } from './tipos'

interface Props {
  preguntas: Pregunta[]
  /** Pregunta cuyo cambio se está guardando. */
  ocupada: number | null
  alCambiarEstado: (pregunta: Pregunta, cambio: EstadoPregunta) => void
  alEditar: (pregunta: Pregunta) => void
}

export default function ListaPreguntas({ preguntas, ocupada, alCambiarEstado, alEditar }: Props) {
  if (preguntas.length === 0) {
    return <p className="texto">Todavía no hay preguntas. Crea la primera.</p>
  }

  return (
    <ul className="lista">
      {preguntas.map((pregunta) => (
        <li key={pregunta.id} className={pregunta.activa ? undefined : 'admin-inactiva'}>
          <h3 className="admin-pregunta">
            {pregunta.texto}
            {!pregunta.activa && <span className="admin-insignia">Inactiva</span>}
          </h3>
          {pregunta.tipo === 'texto' ? (
            <p className="admin-detalle">Texto libre. Sugerencia: {pregunta.sugerencia ?? 'sin sugerencia'}</p>
          ) : (
            <details className="admin-detalle">
              <summary>{pregunta.opciones.length === 1 ? '1 opción' : `${pregunta.opciones.length} opciones`}</summary>
              <dl>
                {pregunta.opciones.map((opcion) => (
                  <div key={opcion.id}>
                    <dt>{opcion.texto}</dt>
                    <dd>{opcion.sugerencia}</dd>
                  </div>
                ))}
              </dl>
            </details>
          )}
          <div className="admin-acciones">
            <Interruptor
              etiqueta="Activa"
              detalle={pregunta.texto}
              marcado={pregunta.activa}
              deshabilitado={ocupada === pregunta.id}
              alCambiar={(activa) => alCambiarEstado(pregunta, { activa })}
            />
            <Interruptor
              etiqueta="Obligatoria"
              detalle={pregunta.texto}
              marcado={pregunta.obligatoria}
              deshabilitado={ocupada === pregunta.id}
              alCambiar={(obligatoria) => alCambiarEstado(pregunta, { obligatoria })}
            />
            <button className="boton boton-secundario" type="button" onClick={() => alEditar(pregunta)}>
              Editar<span className="solo-lectura"> {pregunta.texto}</span>
            </button>
          </div>
        </li>
      ))}
    </ul>
  )
}
