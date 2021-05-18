import React from 'react';
import ReactDOM from 'react-dom';
import App from '../src/App';

it('Renders App component.', () => {
    const root = document.createElement('div');
    ReactDOM.render(<App />, root);
    ReactDOM.unmountComponentAtNode(root);
});
