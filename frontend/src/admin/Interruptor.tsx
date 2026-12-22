interface Props {
  etiqueta: string
  /** Texto adicional para lectores de pantalla, por ejemplo a qué pregunta pertenece. */
  detalle?: string
  marcado: boolean
  deshabilitado?: boolean
  alCambiar: (marcado: boolean) => void
}

export default function Interruptor({ etiqueta, detalle, marcado, deshabilitado, alCambiar }: Props) {
  return (
    <label className="interruptor">
      <input
        type="checkbox"
        role="switch"
        checked={marcado}
        disabled={deshabilitado}
        onChange={(e) => alCambiar(e.target.checked)}
      />
      <span>
        {etiqueta}
        {detalle && <span className="solo-lectura"> {detalle}</span>}
      </span>
    </label>
  )
}
