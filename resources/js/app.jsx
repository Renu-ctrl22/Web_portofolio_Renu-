import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import Home from './Home';

// Render React components if their mounting points exist
const homeRoot = document.getElementById('react-home-root');
if (homeRoot) {
    const root = createRoot(homeRoot);
    root.render(<Home />);
}
