import React, { useRef, useEffect } from 'react';
import { animate } from 'animejs';
import './ClayComponents.css';

const useClayAnimation = (ref, isEmergency = false) => {
  const animatePress = (isPressed) => {
    try {
      if (!ref.current) return;

      // Scale animation
      if (typeof animate === 'function') {
        animate({
          targets: ref.current,
          scale: isPressed ? 0.97 : 1,
          duration: 150,
          easing: 'easeOutQuad'
        });
      }

      // Shadow animation
      if (isPressed) {
        ref.current.style.boxShadow = isEmergency 
          ? 'inset 0 4px 8px rgba(0, 0, 0, 0.3)' 
          : 'var(--clay-pressed)';
      } else {
        ref.current.style.boxShadow = isEmergency 
          ? '0 8px 20px rgba(155, 28, 28, 0.25), inset 0 2px 4px rgba(255, 255, 255, 0.3)' 
          : 'var(--clay-outer), var(--clay-inner)';
      }
    } catch (err) {
      console.warn('Animation error:', err);
    }
  };
  return animatePress;
};

export const ClaySurface = ({ children, className = '', style = {}, ...props }) => {
  return (
    <div className={`clay-surface ${className}`} style={style} {...props}>
      {children}
    </div>
  );
};

export const ClayButton = ({ 
  children, 
  onClick, 
  isEmergency = false, 
  isSuccess = false,
  className = '', 
  style = {},
  ...props 
}) => {
  const btnRef = useRef(null);
  const animatePress = useClayAnimation(btnRef, isEmergency || isSuccess);

  return (
    <button
      ref={btnRef}
      onClick={onClick}
      onMouseDown={() => animatePress(true)}
      onMouseUp={() => animatePress(false)}
      onMouseLeave={() => animatePress(false)}
      onTouchStart={() => animatePress(true)}
      onTouchEnd={() => animatePress(false)}
      className={`clay-button ${isEmergency ? 'emergency' : ''} ${isSuccess ? 'success' : ''} ${className}`}
      style={style}
      {...props}
    >
      {children}
    </button>
  );
};

export const ClayIconButton = ({ children, onClick, className = '', ...props }) => {
  const btnRef = useRef(null);
  const animatePress = useClayAnimation(btnRef);

  return (
    <button
      ref={btnRef}
      onClick={onClick}
      onMouseDown={() => animatePress(true)}
      onMouseUp={() => animatePress(false)}
      onMouseLeave={() => animatePress(false)}
      onTouchStart={() => animatePress(true)}
      onTouchEnd={() => animatePress(false)}
      className={`clay-icon-button ${className}`}
      {...props}
    >
      {children}
    </button>
  );
};

export const ClayChip = ({ label, selected, onClick, className = '', ...props }) => {
  const chipRef = useRef(null);
  const animatePress = useClayAnimation(chipRef);

  useEffect(() => {
    if (chipRef.current) {
      if (selected) {
        chipRef.current.style.boxShadow = 'var(--clay-pressed)';
        chipRef.current.style.backgroundColor = 'rgba(155, 28, 28, 0.05)';
        chipRef.current.style.color = 'var(--emergency-red)';
      } else {
        chipRef.current.style.boxShadow = 'var(--clay-outer), var(--clay-inner)';
        chipRef.current.style.backgroundColor = 'var(--clay-surface)';
        chipRef.current.style.color = 'var(--text-primary)';
      }
    }
  }, [selected]);

  return (
    <button
      ref={chipRef}
      onClick={onClick}
      onMouseDown={() => animatePress(true)}
      onMouseUp={() => animatePress(false)}
      onMouseLeave={() => animatePress(false)}
      onTouchStart={() => animatePress(true)}
      onTouchEnd={() => animatePress(false)}
      className={`clay-chip ${selected ? 'selected' : ''} ${className}`}
      {...props}
    >
      {label}
    </button>
  );
};

export const ClayInput = ({ label, ...props }) => {
  return (
    <div className="clay-input-wrapper">
      {label && <label className="clay-input-label">{label}</label>}
      <input className="clay-input" {...props} />
    </div>
  );
};
