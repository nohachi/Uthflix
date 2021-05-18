import React, { createContext, useContext } from 'react';

const AuthKeyContext = createContext();

export default AuthKeyContext;

export function useAuthKeyContext() {
    return useContext(AuthKeyContext);
}

export function AuthKeyContextProvider({ children, value }) {
    return (
        <AuthKeyContext.Provider value={value}>
            {children}
        </AuthKeyContext.Provider>
    );
}
