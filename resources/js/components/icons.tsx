import * as React from "react"

export const BookLogo = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" className="text-brand-foreground">
        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
        <path d="M19 15H7.5C6.11929 15 5 16.1193 5 17.5C5 18.8807 6.11929 20 7.5 20H19V15Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
        <path d="M11 6H15" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
        <path d="M11 10H15" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
    </svg>
)

export const SearchIcon = ({ size = 16 }: { size?: number }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width={size} height={size} fill="none">
        <path d="M17.5 17.5L22 22" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
        <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="currentColor" strokeWidth="2.2" strokeLinejoin="round" />
    </svg>
)

export const ChevronDown = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="none" className="text-muted-foreground">
        <path d="M18 9L12 15L6 9" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
)

export const HomeIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 21V12.5M12 21H18C19.6569 21 21 19.6569 21 18V10.1569C21 9.17295 20.5188 8.25191 19.7111 7.6946L14.7111 4.24629C13.1118 3.1423 10.8882 3.1423 9.28889 4.24629L4.28889 7.6946C3.48119 8.25191 3 9.17295 3 10.1569V18C3 19.6569 4.34315 21 6 21H12Z" stroke="currentColor" strokeWidth="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
)

export const SettingsIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round"/>
    </svg>
)

export const LogoutIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none">
        <path d="M12 15L15 12M15 12L12 9M15 12H4M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 21 12 21" stroke="currentColor" strokeWidth="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
)

export const ArrowRightIcon = ({ size = 16 }: { size?: number }) => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width={size} height={size} fill="none">
        <path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" strokeWidth="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
)

export const CloseIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none">
        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" strokeWidth="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
)

export const TickIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="text-emerald-600 shrink-0">
        <path d="M4 12L9 17L20 6M9 12L14 7" stroke="currentColor" strokeWidth="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
)

export const AlertCircleIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="shrink-0">
        <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2" />
        <path d="M12 8V12" stroke="currentColor" strokeWidth="2" stroke-linecap="round" />
        <circle cx="12" cy="16" r="1" fill="currentColor" />
    </svg>
)

export const InfoIcon = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" className="text-muted-foreground shrink-0">
        <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2" />
        <path d="M12 16V12" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
        <circle cx="12" cy="8" r="1" fill="currentColor"/>
    </svg>
)

export const BookIconSmall = () => (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none">
        <path d="M19 22H7.5C5.01472 22 3 19.9853 3 17.5V6.5C3 4.01472 5.01472 2 7.5 2H19V22Z" stroke="currentColor" strokeWidth="2" />
    </svg>
)
