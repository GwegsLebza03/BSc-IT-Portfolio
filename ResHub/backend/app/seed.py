import click
from .extensions import db
from .models import User, Listing


def register_commands(app):
    @app.cli.command("seed")
    def seed():
        """Create demo users and listings (only on an empty database)."""
        if User.query.first():
            click.echo("Database already has data, skipping.")
            return

        provider = User(
            full_name="Demo Provider",
            email="provider@reshub.co.za",
            role="provider",
        )
        provider.set_password("Provider@1234")

        student = User(
            full_name="Demo Student",
            email="student@reshub.co.za",
            role="student",
        )
        student.set_password("Student@1234")

        db.session.add_all([provider, student])
        db.session.flush()

        UP, UNISA, TUT = (
            "University of Pretoria",
            "University of South Africa",
            "Tshwane University of Technology",
        )

        rows = [
            ("Sunrise Apartments", 4500, 0.8, "Hatfield", UP, 4.5, 28, "limited"),
            ("Campus View Residence", 3800, 1.2, "Arcadia", UP, 4.3, 18, "available"),
            ("Maple House", 4200, 0.5, "Hatfield", UP, 4.6, 32, "booked"),
            ("Urban Nest", 3600, 1.5, "Pretoria Central", TUT, 4.2, 12, "available"),
            ("Greenfield Studios", 5200, 0.9, "Brooklyn", UP, 4.7, 41, "available"),
            ("Hillcrest Lodge", 2900, 2.1, "Sunnyside", UNISA, 4.0, 9, "available"),
        ]

        for name, price, distance, area, campus, rating, reviews, status in rows:
            db.session.add(
                Listing(
                    name=name,
                    price=price,
                    distance=distance,
                    area=area,
                    campus=campus,
                    rating=rating,
                    reviews=reviews,
                    status=status,
                    provider_id=provider.id,
                )
            )

        # Demo accounts are verified so they can be used immediately.
        for user in (provider, student):
            user.email_verified = True

        db.session.commit()

        click.echo("Seeded demo accounts:")
        click.echo("  provider@reshub.co.za / Provider@1234")
        click.echo("  student@reshub.co.za  / Student@1234")
        click.echo("No default administrator is created. Promote your own verified account with:")
        click.echo("  flask --app run make-admin your-email@example.com")

    @app.cli.command("make-admin")
    @click.argument("email")
    def make_admin(email):
        """Promote an existing account to administrator (run from a trusted host shell)."""
        user = User.query.filter_by(email=email.strip().lower()).first()
        if not user:
            raise click.ClickException(
                "Account not found. Register, verify your email, then run this command again."
            )
        if not user.is_active or not user.email_verified:
            raise click.ClickException(
                "The account must be active and email-verified before it can become an administrator."
            )
        user.role = "admin"
        db.session.commit()
        click.echo(f"Administrator access granted to {user.email}.")
