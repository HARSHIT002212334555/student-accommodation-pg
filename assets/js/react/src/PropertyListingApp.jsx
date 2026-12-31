// JSX Reference Source for PropertyListingApp (compiled zero-build equivalent runs in ../PropertyListingApp.js)
import React, { useState, useEffect, useCallback, useRef } from 'react';

export function PropertyCard({ property, onToggleInterest, togglingId }) {
  const isBusy = togglingId === property.id;
  return (
    <div className="col-md-6 col-xl-4">
      <div className="property-card">
        <div className="property-img-wrap">
          <img src={property.image} alt={property.name} loading="lazy" />
          {property.is_verified && (
            <span className="verified-pill">
              <i className="bi bi-patch-check-fill text-info me-1" />Verified
            </span>
          )}
          <button
            type="button"
            className={`interest-btn ${property.is_interested ? 'active' : ''}`}
            onClick={() => onToggleInterest(property.id)}
            disabled={isBusy}
          >
            {isBusy ? (
              <span className="spinner-border spinner-border-sm" />
            ) : (
              <i className={`bi ${property.is_interested ? 'bi-heart-fill' : 'bi-heart'}`} />
            )}
            <span>{property.interested_count}</span>
          </button>
        </div>
        <div className="p-3 d-flex flex-column flex-grow-1">
          <div className="d-flex justify-content-between align-items-center mb-2">
            <span className={`badge rounded-pill ${window.PGLife.genderBadgeClass(property.gender)}`}>
              {window.PGLife.genderLabel(property.gender)}
            </span>
            <span className="rating-pill">
              <i className="bi bi-star-fill" /> {Number(property.rating).toFixed(1)}
            </span>
          </div>
          <h5 className="fw-bold mb-1">
            <a href={`property_detail.php?id=${property.id}`} className="text-decoration-none text-dark">
              {property.name}
            </a>
          </h5>
          <p className="text-muted small mb-2">
            <i className="bi bi-geo-alt me-1 text-primary" />
            {property.city} &bull; {property.address}
          </p>
          <div className="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
            <div>
              <span className="fs-5 fw-bold text-primary">{window.PGLife.formatPrice(property.price)}</span>
              <span className="text-muted small"> / month</span>
            </div>
            <a href={`property_detail.php?id=${property.id}`} className="btn btn-primary btn-sm rounded-pill px-3">
              View Details
            </a>
          </div>
        </div>
      </div>
    </div>
  );
}
