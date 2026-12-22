export type TipoPregunta = 'opcion' | 'texto'

export interface Opcion {
  id: number
  texto: string
  sugerencia: string
}

export interface Pregunta {
  id: number
  texto: string
  tipo: TipoPregunta
  sugerencia: string | null
  activa: boolean
  obligatoria: boolean
  opciones: Opcion[]
}

/** Contenido que envía el formulario. Las opciones nuevas van sin `id`. */
export interface DatosPregunta {
  texto: string
  tipo: TipoPregunta
  sugerencia?: string
  activa: boolean
  obligatoria: boolean
  opciones?: { id?: number; texto: string; sugerencia: string }[]
}

export type EstadoPregunta = Partial<Pick<Pregunta, 'activa' | 'obligatoria'>>
