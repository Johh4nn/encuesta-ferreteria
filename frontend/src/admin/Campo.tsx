import { useId } from 'react'

interface Props {
  etiqueta: string
  valor: string
  alCambiar: (valor: string) => void
  error?: string
  tipo?: 'text' | 'email' | 'password'
  multilinea?: boolean
  maximo?: number
  autoCompletar?: string
}

export default function Campo({
  etiqueta,
  valor,
  alCambiar,
  error,
  tipo = 'text',
  multilinea = false,
  maximo,
  autoCompletar,
}: Props) {
  const id = useId()
  const comunes = {
    id,
    className: 'campo',
    value: valor,
    maxLength: maximo,
    'aria-required': true,
    'aria-invalid': Boolean(error),
    'aria-describedby': error ? `${id}-error` : undefined,
  }

  return (
    <div>
      <label className="etiqueta" htmlFor={id}>{etiqueta}</label>
      {multilinea ? (
        <textarea {...comunes} rows={2} onChange={(e) => alCambiar(e.target.value)} />
      ) : (
        <input {...comunes} type={tipo} autoComplete={autoCompletar} onChange={(e) => alCambiar(e.target.value)} />
      )}
      {error && <p id={`${id}-error`} className="admin-error">{error}</p>}
    </div>
  )
}
