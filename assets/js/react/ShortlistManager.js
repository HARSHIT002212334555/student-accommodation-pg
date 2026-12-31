/**
 * React 18 Student Shortlist Manager Component (Dashboard)
 * Fetches shortlisted properties via AJAX and allows instant removal without page reload.
 */
(function () {
    const e = React.createElement;
    const { useState, useEffect, useCallback } = React;

    function ShortlistManager() {
        const [items, setItems] = useState([]);
        const [loading, setLoading] = useState(true);
        const [removingId, setRemovingId] = useState(null);

        const loadShortlist = useCallback(async () => {
            setLoading(true);
            try {
                const res = await fetch('api/shortlist.php');
                const data = await res.json();
                setItems(data.properties || []);
            } catch (err) {
                PGLife.showToast('Unable to load shortlist.', 'error');
            } finally {
                setLoading(false);
            }
        }, []);

        useEffect(() => {
            loadShortlist();
        }, [loadShortlist]);

        const handleRemove = async (propertyId) => {
            setRemovingId(propertyId);
            const res = await PGLife.toggleInterest(propertyId);
            setRemovingId(null);
            if (res && !res.is_interested) {
                setItems((prev) => prev.filter((item) => item.id !== propertyId));
            }
        };

        if (loading) {
            return e(
                'div',
                { className: 'bg-white border rounded-4 p-5 text-center' },
                e('div', { className: 'spinner-border text-primary mb-2' }),
                e('p', { className: 'small text-muted mb-0' }, 'Fetching your shortlisted PGs...')
            );
        }

        return e(
            'div',
            { className: 'bg-white border rounded-4 p-4' },
            e(
                'div',
                { className: 'd-flex justify-content-between align-items-center mb-3' },
                e(
                    'div',
                    null,
                    e('h5', { className: 'fw-bold mb-0' }, 'My Shortlisted PGs'),
                    e('span', { className: 'small text-muted' }, `${items.length} saved ${items.length === 1 ? 'property' : 'properties'}`)
                ),
                e(
                    'a',
                    { href: 'property_list.php', className: 'btn btn-outline-primary btn-sm rounded-pill px-3' },
                    e('i', { className: 'bi bi-plus-lg me-1' }),
                    'Explore More'
                )
            ),
            items.length === 0
                ? e(
                      'div',
                      { className: 'text-center py-4' },
                      e('div', { className: 'city-icon-wrap mb-3' }, e('i', { className: 'bi bi-heart' })),
                      e('h6', { className: 'fw-bold' }, 'No Shortlisted Properties Yet'),
                      e('p', { className: 'small text-muted mb-3' }, 'Click the heart icon on any PG to save it here for comparison.'),
                      e(
                          'a',
                          { href: 'property_list.php', className: 'btn btn-primary btn-sm rounded-pill px-4' },
                          'Browse PG Listings'
                      )
                  )
                : e(
                      'div',
                      { className: 'd-grid gap-3' },
                      items.map((prop) =>
                          e(
                              'div',
                              {
                                  key: prop.id,
                                  className: 'border rounded-3 p-3 d-flex flex-column flex-sm-row align-items-sm-center gap-3',
                              },
                              e('img', {
                                  src: prop.image,
                                  alt: prop.name,
                                  className: 'rounded-3 object-fit-cover',
                                  style: { width: '110px', height: '82px', flexShrink: 0 },
                              }),
                              e(
                                  'div',
                                  { className: 'flex-grow-1' },
                                  e(
                                      'div',
                                      { className: 'd-flex align-items-center gap-2 mb-1' },
                                      e(
                                          'span',
                                          { className: `badge rounded-pill ${PGLife.genderBadgeClass(prop.gender)}` },
                                          PGLife.genderLabel(prop.gender)
                                      ),
                                      e(
                                          'span',
                                          { className: 'rating-pill' },
                                          e('i', { className: 'bi bi-star-fill' }),
                                          ' ',
                                          Number(prop.rating).toFixed(1)
                                      )
                                  ),
                                  e(
                                      'h6',
                                      { className: 'fw-bold mb-1' },
                                      e(
                                          'a',
                                          {
                                              href: `property_detail.php?id=${prop.id}`,
                                              className: 'text-decoration-none text-dark',
                                          },
                                          prop.name
                                      )
                                  ),
                                  e(
                                      'div',
                                      { className: 'small text-muted' },
                                      e('i', { className: 'bi bi-geo-alt me-1 text-primary' }),
                                      `${prop.city} • ${prop.address}`
                                  )
                              ),
                              e(
                                  'div',
                                  { className: 'text-sm-end d-flex flex-sm-column align-items-center align-items-sm-end justify-content-between gap-2' },
                                  e('div', { className: 'fw-bold text-primary' }, `${PGLife.formatPrice(prop.price)}/mo`),
                                  e(
                                      'div',
                                      { className: 'd-flex gap-2' },
                                      e(
                                          'a',
                                          {
                                              href: `property_detail.php?id=${prop.id}`,
                                              className: 'btn btn-light btn-sm border rounded-pill px-3',
                                          },
                                          'View'
                                      ),
                                      e(
                                          'button',
                                          {
                                              type: 'button',
                                              className: 'btn btn-outline-danger btn-sm rounded-pill px-3',
                                              disabled: removingId === prop.id,
                                              onClick: () => handleRemove(prop.id),
                                          },
                                          removingId === prop.id
                                              ? e('span', { className: 'spinner-border spinner-border-sm' })
                                              : e('i', { className: 'bi bi-trash3' })
                                      )
                                  )
                              )
                          )
                      )
                  )
        );
    }

    const rootEl = document.getElementById('react-shortlist-root');
    if (rootEl) {
        ReactDOM.createRoot(rootEl).render(e(ShortlistManager));
    }
})();
