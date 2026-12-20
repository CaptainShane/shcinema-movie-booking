import { useMemo, useState } from 'react'
import { useApp } from '../context/AppContext'
import { primaryKeys } from '../data/mockData'
import { Modal } from './ui'

// Generic "view / add / edit" table used by every dashboard page.
// `config` comes from pages/dashboard/resources.jsx.
export default function CrudTable({ table, config }) {
  const app = useApp()
  const pk = primaryKeys[table]
  const rows = app.data[table]
  const [query, setQuery] = useState('')
  const [filter, setFilter] = useState('all')
  const [editing, setEditing] = useState(null) // null | {} (new) | row
  const [form, setForm] = useState({})

  const fields = config.fields?.(app) ?? []

  const visible = useMemo(() => {
    const q = query.trim().toLowerCase()
    return rows
      .filter((r) => filter === 'all' || r[config.filter.key] === filter)
      .filter((r) => !q || config.columns.some((c) => String(c.text ? c.text(r, app) : r[c.key] ?? '').toLowerCase().includes(q)))
      .slice()
      .sort((a, b) => (config.sortDesc ? b[pk] - a[pk] : a[pk] - b[pk]))
  }, [rows, query, filter, config, pk, app])

  const open = (row) => {
    setEditing(row ?? {})
    setForm(row ? { ...row } : Object.fromEntries(fields.map((f) => [f.key, f.default ?? ''])))
  }
  const close = () => setEditing(null)

  const save = (e) => {
    e.preventDefault()
    const record = { ...form }
    for (const f of fields) {
      if (f.type === 'number' || f.numeric) record[f.key] = record[f.key] === '' ? null : Number(record[f.key])
    }
    if (editing[pk]) app.updateRecord(table, record)
    else app.addRecord(table, record)
    close()
  }

  const isNew = editing && !editing[pk]

  return (
    <>
      <div className="card table-card fade-in">
        <div className="table-toolbar">
          <input id={`${table}-search`} className="input" placeholder={`Search ${config.title.toLowerCase()}…`} value={query} onChange={(e) => setQuery(e.target.value)} />
          {config.filter && (
            <div className="row" style={{ gap: 6 }}>
              {['all', ...config.filter.options].map((o) => (
                <button key={o} id={`${table}-filter-${o}`} className={`chip ${filter === o ? 'active' : ''}`} onClick={() => setFilter(o)} style={{ textTransform: 'capitalize' }}>
                  {o}
                </button>
              ))}
            </div>
          )}
          <span className="spacer" />
          {!config.readOnly && (
            <button id={`${table}-add`} className="btn btn-primary btn-sm" onClick={() => open(null)}>＋ Add {config.singular}</button>
          )}
        </div>
        <div className="table-scroll">
          <table className="data">
            <thead>
              <tr>
                {config.columns.map((c) => <th key={c.key}>{c.label}</th>)}
                {(!config.readOnly || config.rowActions) && <th style={{ textAlign: 'right' }}>Actions</th>}
              </tr>
            </thead>
            <tbody>
              {visible.map((r) => (
                <tr key={r[pk]}>
                  {config.columns.map((c) => (
                    <td key={c.key} className={c.key === pk ? 'td-id' : ''}>
                      {c.render ? c.render(r, app) : (r[c.key] ?? <span className="muted">—</span>)}
                    </td>
                  ))}
                  {(!config.readOnly || config.rowActions) && (
                    <td>
                      <div className="td-actions">
                        {config.rowActions?.(r, app)}
                        {!config.readOnly && (
                          <button id={`${table}-edit-${r[pk]}`} className="btn btn-sm" onClick={() => open(r)}>✎ Edit</button>
                        )}
                      </div>
                    </td>
                  )}
                </tr>
              ))}
              {visible.length === 0 && (
                <tr><td colSpan={99} className="muted" style={{ textAlign: 'center', padding: 40 }}>No records found.</td></tr>
              )}
            </tbody>
          </table>
        </div>
        <div className="table-foot">Showing {visible.length} of {rows.length} rows · table <span className="mono">{table}</span></div>
      </div>

      {editing && (
        <Modal
          title={isNew ? `Add ${config.singular}` : `Edit ${config.singular} #${editing[pk]}`}
          onClose={close}
          footer={<>
            <button id={`${table}-cancel`} className="btn" onClick={close}>Cancel</button>
            <button id={`${table}-save`} className="btn btn-primary" type="submit" form={`${table}-form`}>{isNew ? 'Create' : 'Save changes'}</button>
          </>}
        >
          <form id={`${table}-form`} onSubmit={save} style={{ display: 'grid', gap: 16 }}>
            {fields.filter((f) => !(f.newOnly && !isNew)).map((f) => (
              <div className="field" key={f.key}>
                <label htmlFor={`${table}-field-${f.key}`}>{f.label}</label>
                {f.type === 'select' ? (
                  <select id={`${table}-field-${f.key}`} className="input" required={f.required} value={form[f.key] ?? ''} onChange={(e) => setForm({ ...form, [f.key]: e.target.value })}>
                    <option value="" disabled>Select…</option>
                    {f.options.map((o) => <option key={o.value} value={o.value}>{o.label}</option>)}
                  </select>
                ) : f.type === 'textarea' ? (
                  <textarea id={`${table}-field-${f.key}`} className="input" value={form[f.key] ?? ''} onChange={(e) => setForm({ ...form, [f.key]: e.target.value })} />
                ) : (
                  <input id={`${table}-field-${f.key}`} className="input" type={f.type ?? 'text'} step={f.step} min={f.min} required={f.required}
                    value={form[f.key] ?? ''} onChange={(e) => setForm({ ...form, [f.key]: e.target.value })} />
                )}
              </div>
            ))}
          </form>
        </Modal>
      )}
    </>
  )
}
