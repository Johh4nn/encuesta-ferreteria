import type { DatosPregunta, EstadoPregunta, Pregunta } from './tipos'

export type ErroresCampo = Record<string, string[]>

export class ErrorApi extends Error {
  estado: number
  errores: ErroresCampo

  constructor(mensaje: string, estado = 0, errores: ErroresCampo = {}) {
    super(mensaje)
    this.estado = estado
    this.errores = errores
  }
}

async function pedir<T>(metodo: string, ruta: string, token?: string, cuerpo?: unknown): Promise<T> {
  let respuesta: Response
  try {
    respuesta = await fetch(`/api/admin${ruta}`, {
      method: metodo,
      headers: {
        Accept: 'application/json',
        ...(cuerpo !== undefined && { 'Content-Type': 'application/json' }),
        ...(token && { Authorization: `Bearer ${token}` }),
      },
      body: cuerpo === undefined ? undefined : JSON.stringify(cuerpo),
    })
  } catch {
    throw new ErrorApi('No se pudo conectar con el servidor. Revisa que esté encendido.')
  }

  const datos = await respuesta.json().catch(() => null)
  if (respuesta.ok && datos !== null) return datos as T

  switch (respuesta.status) {
    case 401:
      throw new ErrorApi('Tu sesión terminó. Inicia sesión otra vez.', 401)
    case 404:
      throw new ErrorApi('La pregunta ya no existe. Recarga la página.', 404)
    case 422:
      throw new ErrorApi('Revisa los campos señalados.', 422, datos?.errors ?? {})
    default:
      throw new ErrorApi('El servidor no pudo completar la acción. Inténtalo de nuevo.', respuesta.status)
  }
}

export const iniciarSesion = (email: string, password: string) =>
  pedir<{ token: string }>('POST', '/login', undefined, { email, password })

export const listarPreguntas = (token: string) => pedir<Pregunta[]>('GET', '/preguntas', token)

export const crearPregunta = (token: string, datos: DatosPregunta) =>
  pedir<Pregunta>('POST', '/preguntas', token, datos)

export const editarPregunta = (token: string, id: number, datos: DatosPregunta | EstadoPregunta) =>
  pedir<Pregunta>('PUT', `/preguntas/${id}`, token, datos)
