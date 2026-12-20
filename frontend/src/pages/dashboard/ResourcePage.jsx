import CrudTable from '../../components/CrudTable'
import { resources } from './resources'

// One dashboard page per table: header + generic table.
export default function ResourcePage({ table }) {
  const config = resources[table]
  return (
    <>
      <div className="dash-header">
        <div>
          <h1>{config.title}</h1>
          <p>{config.description}</p>
        </div>
      </div>
      <CrudTable key={table} table={table} config={config} />
    </>
  )
}
