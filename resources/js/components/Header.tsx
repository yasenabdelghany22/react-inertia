import { Link, usePage } from '@inertiajs/react';
import { SharedData } from '@/types';
import { login, logout, register } from '@/routes';
import { Button } from './ui/button';

export default function Header() {
    const { auth } = usePage<SharedData>().props;
    return (
        <header>
            <div className="flex items-center justify-between w-full">
                <a className="group" href="/">
                    <div className="inline-flex items-center gap-4">
                        <img
                            src="/images/logo.png"
                            alt="DevPups"
                            className="h-16 transition group-hover:scale-105 group-hover:-rotate-6 md:h-20 lg:h-24"
                        />
                        <p className="text-lg font-semibold">Dev Pups</p>
                    </div>
                </a>
                {auth.user ?
                    (<div className="flex items-center gap-4">
                        <p>Hi, {auth.user.name}!</p>
                        <Button asChild><Link method="post" href={logout()}>Log out</Link></Button>
                    </div>) :
                    (<Button asChild><Link href={login()}>Log in</Link></Button>)}
            </div>
            <div className="mt-6">
                <h1 className="text-lg font-bold">We've got the best puppies!</h1>
                <p className="text-slate-600">
                    Don't take our word — let the pictures do the talking :)
                </p>
                {!auth.user &&
                    (<p className="text-slate-600 mt-4"><Link className="underline hover:no-underline" href={register()}>Sign in </Link> to keep track of your favourite puppies and add new ones!</p>)
                }
            </div>
        </header>
    )
}
