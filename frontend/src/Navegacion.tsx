import './navegacion.css'

const ENLACES = [
  { ruta: '/', texto: 'Inicio' },
  { ruta: '/encuesta', texto: 'Encuesta' },
  { ruta: '/admin', texto: 'Administración' },
]

export default function Navegacion({ actual }: { actual: string }) {
  return (
    <nav className="navegacion" aria-label="Principal">
      <ul className="contenedor">
        {ENLACES.map(({ ruta, texto }) => (
          <li key={ruta}>
            <a href={ruta} aria-current={ruta === actual ? 'page' : undefined}>{texto}</a>
          </li>
        ))}
      </ul>
    </nav>
  )
}
