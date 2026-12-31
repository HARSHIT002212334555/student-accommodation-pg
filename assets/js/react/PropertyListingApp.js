/**
 * React 18 Interactive Property Listing & AJAX Filter Application
 * Renders FilterBar, LoadingSkeletons, and PropertyCard grid with instant AJAX updates.
 */
(function () {
    const e = React.createElement;
    const { useState, useEffect, useCallback, useRef } = React;

    function LoadingSkeletonGrid() {
        return e(
            'div',
            { className: 'row g-4' },
            [1, 2, 3, 4, 5, 6].map((n) =>
                e(
                    'div',
                    { key: n, className: 'col-md-6 col-xl-4' },
                    e(
                        'div',
                        { className: 'skeleton-card' },
                        e('div', { className: 'skeleton-shimmer', style: { height: '210px' } }),
                        e(
                            'div',
                            { className: 'p-3' },
                            e('div', { className: 'skeleton-shimmer rounded mb-2', style: { height: '18px', width: '45%' } }),
                            e('div', { className: 'skeleton-shimmer rounded mb-2', style: { height: '22px', width: '80%' } }),
                            e('div', { className: 'skeleton-shimmer rounded mb-3', style: { height: '14px', width: '65%' } }),
                            e('div', { className: 'skeleton-shimmer rounded mt-4', style: { height: '32px', width: '100%' } })
                        )
                    )
                )
            )
        );
    }

    function PropertyCard({ property, onToggleInterest, togglingId }) {
        const isBusy = togglingId === property.id;

        return e(
            'div',
            { className: 'col-md-6 col-xl-4' },
            e(
                'div',
                { className: 'property-card' },
                e(
                    'div',
                    { className: 'property-img-wrap' },
                    e('img', {
                        src: property.image,
                        alt: property.name,
                        loading: 'lazy',
                    }),
                    property.is_verified &&
                        e(
                            'span',
                            { className: 'verified-pill' },
                            e('i', { className: 'bi bi-patch-check-fill text-info me-1' }),
                            'Verified'
                        ),
                    e(
                        'button',
                        {
                            type: 'button',
                            className: `interest-btn ${property.is_interested ? 'active' : ''}`,
                            onClick: () => onToggleInterest(property.id),
                            disabled: isBusy,
                            title: property.is_interested ? 'Remove from Shortlist' : 'Mark as Interested',
                        },
                        isBusy
                            ? e('span', { className: 'spinner-border spinner-border-sm' })
                            : e('i', {
                                  className: `bi ${property.is_interested ? 'bi-heart-fill' : 'bi-heart'}`,
                              }),
                        e('span', null, property.interested_count)
                    )
                ),
                e(
                    'div',
                    { className: 'p-3 d-flex flex-column flex-grow-1' },
                    e(
                        'div',
                        { className: 'd-flex justify-content-between align-items-center mb-2' },
                        e(
                            'span',
                            { className: `badge rounded-pill ${PGLife.genderBadgeClass(property.gender)}` },
                            PGLife.genderLabel(property.gender)
                        ),
                        e(
                            'span',
                            { className: 'rating-pill' },
                            e('i', { className: 'bi bi-star-fill' }),
                            ' ',
                            Number(property.rating).toFixed(1)
                        )
                    ),
                    e(
                        'h5',
                        { className: 'fw-bold mb-1' },
                        e(
                            'a',
                            {
                                href: `property_detail.php?id=${property.id}`,
                                className: 'text-decoration-none text-dark',
                            },
                            property.name
                        )
                    ),
                    e(
                        'p',
                        { className: 'text-muted small mb-2' },
                        e('i', { className: 'bi bi-geo-alt me-1 text-primary' }),
                        property.city,
                        ' • ',
                        property.address
                    ),
                    e(
                        'div',
                        { className: 'd-flex flex-wrap gap-1 mb-3' },
                        (property.amenities || []).map((am, idx) =>
                            e(
                                'span',
                                { key: idx, className: 'amenity-chip' },
                                e('i', { className: `bi ${am.icon}` }),
                                am.name
                            )
                        )
                    ),
                    e(
                        'div',
                        { className: 'mt-auto pt-3 border-top d-flex justify-content-between align-items-center' },
                        e(
                            'div',
                            null,
                            e('span', { className: 'fs-5 fw-bold text-primary' }, PGLife.formatPrice(property.price)),
                            e('span', { className: 'text-muted small' }, ' / month')
                        ),
                        e(
                            'a',
                            {
                                href: `property_detail.php?id=${property.id}`,
                                className: 'btn btn-primary btn-sm rounded-pill px-3',
                            },
                            'View Details'
                        )
                    )
                )
            )
        );
    }

    function PropertyListingApp() {
        const boot = window.__PG_INITIAL_DATA__ || {
            cities: [],
            initialFilters: {},
            initialProperties: [],
        };

        const [filters, setFilters] = useState({
            city: boot.initialFilters.city || '',
            gender: boot.initialFilters.gender || '',
            max_price: boot.initialFilters.max_price || '',
            q: boot.initialFilters.q || '',
            sort: boot.initialFilters.sort || 'rating_desc',
        });

        const [properties, setProperties] = useState(boot.initialProperties || []);
        const [loading, setLoading] = useState(false);
        const [togglingId, setTogglingId] = useState(null);
        const [errorMsg, setErrorMsg] = useState('');
        const isFirstRender = useRef(true);

        const fetchFilteredProperties = useCallback(async (nextFilters) => {
            setLoading(true);
            setErrorMsg('');
            try {
                const params = new URLSearchParams();
                Object.entries(nextFilters).forEach(([k, v]) => {
                    if (v !== '' && v !== null && v !== undefined) {
                        params.set(k, v);
                    }
                });

                const queryStr = params.toString();
                const nextUrl = queryStr ? `property_list.php?${queryStr}` : 'property_list.php';
                window.history.replaceState(null, '', nextUrl);

                const res = await fetch(`api/properties.php?${queryStr}`);
                const data = await res.json();
                if (!data.success) {
                    throw new Error(data.message || 'Failed to load properties');
                }
                setProperties(data.properties || []);
            } catch (err) {
                setErrorMsg(err.message || 'Unable to fetch PG listings.');
            } finally {
                setLoading(false);
            }
        }, []);

        useEffect(() => {
            if (isFirstRender.current) {
                isFirstRender.current = false;
                return;
            }
            const timer = setTimeout(() => {
                fetchFilteredProperties(filters);
            }, 180);
            return () => clearTimeout(timer);
        }, [filters, fetchFilteredProperties]);

        useEffect(() => {
            const onAuthChange = () => fetchFilteredProperties(filters);
            window.addEventListener('pglife:auth-changed', onAuthChange);
            return () => window.removeEventListener('pglife:auth-changed', onAuthChange);
        }, [filters, fetchFilteredProperties]);

        const updateFilter = (key, value) => {
            setFilters((prev) => ({ ...prev, [key]: value }));
        };

        const resetFilters = () => {
            setFilters({
                city: '',
                gender: '',
                max_price: '',
                q: '',
                sort: 'rating_desc',
            });
        };

        const handleToggleInterest = async (propertyId) => {
            setTogglingId(propertyId);
            const res = await PGLife.toggleInterest(propertyId);
            setTogglingId(null);
            if (res) {
                setProperties((prev) =>
                    prev.map((p) =>
                        p.id === propertyId
                            ? { ...p, is_interested: res.is_interested, interested_count: res.interested_count }
                            : p
                    )
                );
            }
        };

        const genderOptions = [
            { value: '', label: 'All' },
            { value: 'male', label: 'Boys' },
            { value: 'female', label: 'Girls' },
            { value: 'unisex', label: 'Co-Living' },
        ];

        return e(
            'div',
            { className: 'row g-4' },
            // Left Filter Sidebar
            e(
                'div',
                { className: 'col-lg-3' },
                e(
                    'div',
                    { className: 'filter-panel sticky-top', style: { top: '86px' } },
                    e(
                        'div',
                        { className: 'd-flex justify-content-between align-items-center mb-3' },
                        e('h5', { className: 'fw-bold mb-0' }, e('i', { className: 'bi bi-sliders me-2 text-primary' }), 'Filters'),
                        e(
                            'button',
                            {
                                type: 'button',
                                className: 'btn btn-link btn-sm text-decoration-none p-0',
                                onClick: resetFilters,
                            },
                            'Reset'
                        )
                    ),
                    // Search Keyword
                    e(
                        'div',
                        { className: 'mb-3' },
                        e('label', { className: 'form-label small fw-semibold' }, 'Search Name / Locality'),
                        e('input', {
                            type: 'text',
                            className: 'form-control form-control-sm',
                            placeholder: 'e.g. Koramangala, North Campus...',
                            value: filters.q,
                            onChange: (ev) => updateFilter('q', ev.target.value),
                        })
                    ),
                    // City Select
                    e(
                        'div',
                        { className: 'mb-3' },
                        e('label', { className: 'form-label small fw-semibold' }, 'City'),
                        e(
                            'select',
                            {
                                className: 'form-select form-select-sm',
                                value: filters.city,
                                onChange: (ev) => updateFilter('city', ev.target.value),
                            },
                            e('option', { value: '' }, 'All Cities'),
                            boot.cities.map((c) => e('option', { key: c, value: c }, c))
                        )
                    ),
                    // Gender Pills
                    e(
                        'div',
                        { className: 'mb-3' },
                        e('label', { className: 'form-label small fw-semibold d-block' }, 'Gender Type'),
                        e(
                            'div',
                            { className: 'd-flex flex-wrap gap-1' },
                            genderOptions.map((opt) =>
                                e(
                                    'button',
                                    {
                                        key: opt.value || 'all',
                                        type: 'button',
                                        className: `btn btn-sm rounded-pill ${
                                            filters.gender === opt.value ? 'btn-primary' : 'btn-outline-secondary'
                                        }`,
                                        onClick: () => updateFilter('gender', opt.value),
                                    },
                                    opt.label
                                )
                            )
                        )
                    ),
                    // Budget Filter
                    e(
                        'div',
                        { className: 'mb-3' },
                        e('label', { className: 'form-label small fw-semibold' }, 'Max Monthly Budget'),
                        e(
                            'select',
                            {
                                className: 'form-select form-select-sm',
                                value: filters.max_price,
                                onChange: (ev) => updateFilter('max_price', ev.target.value),
                            },
                            e('option', { value: '' }, 'Any Budget'),
                            e('option', { value: '8000' }, 'Up to ₹8,000'),
                            e('option', { value: '10000' }, 'Up to ₹10,000'),
                            e('option', { value: '12500' }, 'Up to ₹12,500'),
                            e('option', { value: '16000' }, 'Up to ₹16,000')
                        )
                    ),
                    // Sort Order
                    e(
                        'div',
                        { className: 'mb-1' },
                        e('label', { className: 'form-label small fw-semibold' }, 'Sort By'),
                        e(
                            'select',
                            {
                                className: 'form-select form-select-sm',
                                value: filters.sort,
                                onChange: (ev) => updateFilter('sort', ev.target.value),
                            },
                            e('option', { value: 'rating_desc' }, 'Highest Rated'),
                            e('option', { value: 'price_asc' }, 'Rent: Low to High'),
                            e('option', { value: 'price_desc' }, 'Rent: High to Low')
                        )
                    )
                )
            ),
            // Right Results Column
            e(
                'div',
                { className: 'col-lg-9' },
                e(
                    'div',
                    { className: 'd-flex flex-wrap justify-content-between align-items-center mb-3 gap-2' },
                    e(
                        'div',
                        { className: 'small text-muted fw-medium d-flex align-items-center gap-2' },
                        e('span', null, `Showing ${properties.length} PG ${properties.length === 1 ? 'property' : 'properties'}`),
                        filters.city && e('span', { className: 'badge bg-primary-subtle text-primary rounded-pill' }, filters.city),
                        filters.gender &&
                            e('span', { className: 'badge bg-info-subtle text-dark rounded-pill' }, PGLife.genderLabel(filters.gender)),
                        filters.max_price &&
                            e('span', { className: 'badge bg-success-subtle text-success rounded-pill' }, `≤ ₹${Number(filters.max_price).toLocaleString('en-IN')}`)
                    ),
                    loading &&
                        e(
                            'span',
                            { className: 'small text-primary fw-semibold d-inline-flex align-items-center gap-2' },
                            e('span', { className: 'spinner-border spinner-border-sm' }),
                            'Updating via AJAX...'
                        )
                ),
                errorMsg && e('div', { className: 'alert alert-danger' }, errorMsg),
                loading
                    ? e(LoadingSkeletonGrid)
                    : properties.length === 0
                    ? e(
                          'div',
                          { className: 'bg-white border rounded-4 p-5 text-center' },
                          e('div', { className: 'city-icon-wrap mb-3' }, e('i', { className: 'bi bi-search' })),
                          e('h5', { className: 'fw-bold' }, 'No Matching PGs Found'),
                          e('p', { className: 'text-muted small mb-3' }, 'Try widening your budget or clearing one of the active filters.'),
                          e(
                              'button',
                              { type: 'button', className: 'btn btn-primary rounded-pill px-4', onClick: resetFilters },
                              'Show All Properties'
                          )
                      )
                    : e(
                          'div',
                          { className: 'row g-4' },
                          properties.map((prop) =>
                              e(PropertyCard, {
                                  key: prop.id,
                                  property: prop,
                                  onToggleInterest: handleToggleInterest,
                                  togglingId,
                              })
                          )
                      )
            )
        );
    }

    const rootEl = document.getElementById('react-property-listing-root');
    if (rootEl) {
        ReactDOM.createRoot(rootEl).render(e(PropertyListingApp));
    }
})();
