const CLAVE = 'token-admin'

/** El token vive solo en esta pestaña: al cerrarla se pierde la sesión. */
export const leerToken = () => sessionStorage.getItem(CLAVE)
export const guardarToken = (token: string) => sessionStorage.setItem(CLAVE, token)
export const borrarToken = () => sessionStorage.removeItem(CLAVE)
